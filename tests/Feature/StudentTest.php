<?php

namespace Tests\Feature;

use App\Http\Controllers\StudentController;
use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\CorporateCompany;
use App\Models\CorporateInvoice;
use App\Models\Course;
use App\Models\Payment;
use App\Models\Service;
use App\Models\Student;
use App\Models\StudentService;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_student_routes(): void
    {
        $student = Student::factory()->create();

        $this->get('/students')->assertRedirect('/login');
        $this->get('/students/create')->assertRedirect('/login');
        $this->get("/students/{$student->id}")->assertRedirect('/login');
        $this->get("/students/{$student->id}/edit")->assertRedirect('/login');
        $this->post('/students', [])->assertRedirect('/login');
        $this->put("/students/{$student->id}", [])->assertRedirect('/login');
        $this->delete("/students/{$student->id}")->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_student_index(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Jane Doe']);
        $this->enrollInCourse($student);

        $response = $this->actingAs($user)->get('/students');

        $response->assertOk();
        $response->assertSee('Jane Doe');
    }

    public function test_student_index_shows_the_student_id_number(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Jane Doe']);
        $this->enrollInCourse($student);

        $response = $this->actingAs($user)->get('/students');

        $response->assertOk();
        $response->assertSee($student->student_id_number);
    }

    public function test_student_index_can_be_filtered_by_search_term(): void
    {
        $user = User::factory()->create();
        $this->enrollInCourse(Student::factory()->create(['name' => 'Jane Doe', 'email' => 'jane@example.com']));
        $this->enrollInCourse(Student::factory()->create(['name' => 'Jane Austen', 'email' => 'austen@example.com']));
        $this->enrollInCourse(Student::factory()->create(['name' => 'John Smith', 'email' => 'john@example.com']));

        $response = $this->actingAs($user)->get('/students?search=Jane');

        $response->assertOk();
        $response->assertSee('Jane Doe');
        $response->assertSee('Jane Austen');
        $response->assertDontSee('John Smith');
    }

    public function test_a_full_name_search_finds_a_student_whose_stored_name_has_a_middle_name_between_the_typed_words(): void
    {
        // Regression test: searching the exact three-word phrase a
        // director typed used to require it to appear verbatim in the
        // stored name - a real middle name sitting between the first and
        // last name (or any other word-order/spacing difference) made the
        // search find nothing even though the student was right there.
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Saloo Rhema Chukwuemeka Lessi']);
        $this->enrollInCourse($student);
        $this->enrollInCourse(Student::factory()->create(['name' => 'Unrelated Person']));

        $response = $this->actingAs($user)->get('/students?search='.urlencode('Saloo Rhema Lessi'));

        $response->assertRedirect(route('students.show', $student));
    }

    public function test_a_full_name_search_finds_a_student_whose_name_words_are_stored_in_a_different_order(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Lessi Saloo Rhema']);
        $this->enrollInCourse($student);

        $response = $this->actingAs($user)->get('/students?search='.urlencode('Saloo Rhema Lessi'));

        $response->assertRedirect(route('students.show', $student));
    }

    public function test_searching_the_literal_string_zero_is_still_treated_as_a_real_search(): void
    {
        // PHP treats the string "0" as falsy - a naive `if ($search)`
        // check would silently skip search filtering (and the redirect
        // below, since it's also gated on $search being truthy) entirely,
        // even though every zero-padded student_id_number legitimately
        // contains "0" and should filter/match on it like any other digit.
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Jane Doe']);
        $this->enrollInCourse($student);

        $response = $this->actingAs($user)->get('/students?search=0');

        $response->assertRedirect(route('students.show', $student));
    }

    public function test_a_search_matching_exactly_one_student_goes_straight_to_their_profile(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Jane Doe', 'email' => 'jane@example.com']);
        $this->enrollInCourse($student);
        $this->enrollInCourse(Student::factory()->create(['name' => 'John Smith', 'email' => 'john@example.com']));

        $response = $this->actingAs($user)->get('/students?search=Jane');

        $response->assertRedirect(route('students.show', $student));
    }

    public function test_searching_by_student_id_number_goes_straight_to_their_profile(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Jane Doe']);
        $this->enrollInCourse($student);

        $response = $this->actingAs($user)->get('/students?search='.$student->student_id_number);

        $response->assertRedirect(route('students.show', $student));
    }

    public function test_searching_a_phone_number_typed_with_different_formatting_still_matches(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Jane Doe', 'phone' => '08031234567']);
        $this->enrollInCourse($student);

        $response = $this->actingAs($user)->get('/students?search='.urlencode('+234 803 123 4567'));

        $response->assertRedirect(route('students.show', $student));
    }

    public function test_a_search_with_digits_embedded_in_unrelated_text_does_not_falsely_match_by_phone(): void
    {
        $user = User::factory()->create();
        Student::factory()->create(['name' => 'Chinedu Okafor', 'phone' => '07032024999']);

        $response = $this->actingAs($user)->get('/students?search='.urlencode('hello2024world'));

        $response->assertOk();
        $response->assertDontSee('Chinedu Okafor');
    }

    public function test_searching_a_student_id_number_does_not_collide_with_a_payments_receipt_number(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Jane Doe']);
        $this->enrollInCourse($student);
        // In a fresh database this payment's auto-increment id - and so
        // its receipt number's zero-padded suffix - lines up with the
        // student's own id, to prove the receipt lookup can't hijack a
        // plain student ID search just because the digits happen to match.
        Payment::factory()->create();

        $response = $this->actingAs($user)->get('/students?search='.$student->student_id_number);

        $response->assertRedirect(route('students.show', $student));
    }

    public function test_searching_a_receipt_number_goes_straight_to_that_receipt(): void
    {
        $user = User::factory()->create();
        $payment = Payment::factory()->create();

        $response = $this->actingAs($user)->get('/students?search='.$payment->receipt_number);

        $response->assertRedirect(route('payments.receipt', $payment));
    }

    public function test_a_director_sees_a_direct_edit_link_on_each_payment_row(): void
    {
        $director = User::factory()->director()->create();
        $student = Student::factory()->create();
        $payment = Payment::factory()->create(['student_id' => $student->id]);

        $response = $this->actingAs($director)->get(route('students.show', $student));

        $response->assertOk();
        $response->assertSee(route('payments.edit', $payment), false);
    }

    public function test_a_non_director_does_not_see_a_direct_edit_link_on_payment_rows(): void
    {
        $secretary = User::factory()->secretary()->create();
        $student = Student::factory()->create();
        $payment = Payment::factory()->create(['student_id' => $student->id]);

        $response = $this->actingAs($secretary)->get(route('students.show', $student));

        $response->assertOk();
        $response->assertDontSee(route('payments.edit', $payment), false);
    }

    public function test_a_secretary_does_not_see_charges_and_balances_on_the_student_page(): void
    {
        $secretary = User::factory()->secretary()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['fee' => 5000]);
        $student->courses()->attach($course->id, [
            'enrolled_at' => now(),
            'due_date' => now()->addDays(30),
            'status' => 'active',
        ]);
        $service = Service::factory()->create(['price' => 750]);
        StudentService::factory()->create(['student_id' => $student->id, 'service_id' => $service->id, 'price' => 750]);

        $response = $this->actingAs($secretary)->get(route('students.show', $student));

        $response->assertOk();
        // "Financial Overview" (charges/balances/outstanding) stays
        // Director-only - only the payment history itself opened up.
        $response->assertSee(__('Charges and balances are only visible to a Director. Use "Balance Payment" to charge whatever this student currently owes.'));
        $response->assertDontSee('5,000.00');
        $response->assertDontSee('750.00');
    }

    public function test_a_secretary_sees_the_full_payment_history_on_the_student_page(): void
    {
        $secretary = User::factory()->secretary()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['fee' => 5000]);
        $student->courses()->attach($course->id, [
            'enrolled_at' => now(),
            'due_date' => now()->addDays(30),
            'status' => 'active',
        ]);
        $payment = Payment::factory()->create(['student_id' => $student->id, 'course_id' => $course->id, 'amount' => 1234.56]);

        $response = $this->actingAs($secretary)->get(route('students.show', $student));

        $response->assertOk();
        $response->assertSee('1,234.56');
        $response->assertSee(route('payments.receipt', $payment), false);
        $response->assertSee(route('payments.record.create', ['student_id' => $student->id]), false);
        // Editing a payment outright stays Director-only.
        $response->assertDontSee(route('payments.edit', $payment), false);
    }

    public function test_a_director_sees_financial_figures_on_the_student_page(): void
    {
        $director = User::factory()->director()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['fee' => 5000]);
        $student->courses()->attach($course->id, [
            'enrolled_at' => now(),
            'due_date' => now()->addDays(30),
            'status' => 'active',
        ]);
        Payment::factory()->create(['student_id' => $student->id, 'course_id' => $course->id, 'amount' => 1234.56]);

        $response = $this->actingAs($director)->get(route('students.show', $student));

        $response->assertOk();
        $response->assertSee('Financial Overview');
        $response->assertSee('1,234.56');
    }

    /**
     * A walk-in who only ever registered for a flat catalog service
     * (Driver's License, Learner's Permit, Online Certificate, School
     * Certificate) is still a real Student row for legacy reasons, but
     * must not show up mixed in with people who actually registered for
     * driver training - that's what the dedicated "walkin" filter and the
     * Service Applicants section are for.
     */
    public function test_the_default_students_list_excludes_a_walkin_only_registrant(): void
    {
        $user = User::factory()->create();
        $walkin = Student::factory()->create(['name' => 'Walkin Wale']);
        $service = Service::factory()->create(['name' => "Learner's Permit"]);
        StudentService::factory()->create(['student_id' => $walkin->id, 'service_id' => $service->id]);
        $trainee = Student::factory()->create(['name' => 'Training Tolu']);
        $this->enrollInCourse($trainee);

        $response = $this->actingAs($user)->get('/students');

        $response->assertOk();
        $response->assertSee('Training Tolu');
        $response->assertDontSee('Walkin Wale');
    }

    public function test_a_student_who_trains_and_also_bought_a_walkin_service_still_shows_on_the_default_list(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Both Bisi']);
        $this->enrollInCourse($student);
        $service = Service::factory()->create(['name' => "Learner's Permit"]);
        StudentService::factory()->create(['student_id' => $student->id, 'service_id' => $service->id]);

        $response = $this->actingAs($user)->get('/students');

        $response->assertOk();
        $response->assertSee('Both Bisi');
    }

    public function test_the_walkin_filter_still_finds_a_walkin_only_registrant(): void
    {
        $user = User::factory()->create();
        $walkin = Student::factory()->create(['name' => 'Walkin Wale']);
        $service = Service::factory()->create(['name' => "Learner's Permit"]);
        StudentService::factory()->create(['student_id' => $walkin->id, 'service_id' => $service->id]);

        $response = $this->actingAs($user)->get('/students?enrollment=walkin');

        $response->assertOk();
        $response->assertSee('Walkin Wale');
    }

    public function test_a_secretary_does_not_see_the_amount_column_on_the_walkin_students_list(): void
    {
        $secretary = User::factory()->secretary()->create();
        $student = Student::factory()->create();
        $service = Service::factory()->create(['price' => 9999]);
        StudentService::factory()->create(['student_id' => $student->id, 'service_id' => $service->id, 'price' => 9999]);

        $response = $this->actingAs($secretary)->get('/students?enrollment=walkin');

        $response->assertOk();
        $response->assertDontSee('9,999.00');
    }

    public function test_a_director_sees_the_amount_column_on_the_walkin_students_list(): void
    {
        $director = User::factory()->director()->create();
        $student = Student::factory()->create();
        $service = Service::factory()->create(['price' => 9999]);
        StudentService::factory()->create(['student_id' => $student->id, 'service_id' => $service->id, 'price' => 9999]);

        $response = $this->actingAs($director)->get('/students?enrollment=walkin');

        $response->assertOk();
        $response->assertSee('9,999.00');
    }

    public function test_student_index_can_be_filtered_by_status(): void
    {
        $user = User::factory()->create();
        $this->enrollInCourse(Student::factory()->create(['name' => 'Active Student', 'status' => 'active']));
        $this->enrollInCourse(Student::factory()->create(['name' => 'Withdrawn Student', 'status' => 'withdrawn']));

        $response = $this->actingAs($user)->get('/students?status=withdrawn');

        $response->assertOk();
        $response->assertSee('Withdrawn Student');
        $response->assertDontSee('Active Student');
    }

    public function test_student_index_can_be_filtered_by_course(): void
    {
        $user = User::factory()->create();
        $courseA = Course::factory()->create(['name' => 'Course A']);
        $courseB = Course::factory()->create(['name' => 'Course B']);
        $studentA = Student::factory()->create(['name' => 'In Course A']);
        $studentB = Student::factory()->create(['name' => 'In Course B']);
        $studentA->courses()->attach($courseA->id, ['enrolled_at' => now(), 'status' => 'active']);
        $studentB->courses()->attach($courseB->id, ['enrolled_at' => now(), 'status' => 'active']);

        $response = $this->actingAs($user)->get("/students?course_id={$courseA->id}");

        $response->assertOk();
        $response->assertSee('In Course A');
        $response->assertDontSee('In Course B');
    }

    public function test_student_index_can_be_filtered_by_payment_lock_status(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create();
        $lockedStudent = Student::factory()->create(['name' => 'Locked Student']);
        $clearStudent = Student::factory()->create(['name' => 'Clear Student']);
        $lockedStudent->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'locked', 'locked_reason' => 'overdue_balance']);
        $clearStudent->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);

        $response = $this->actingAs($user)->get('/students?payment=locked');

        $response->assertOk();
        $response->assertSee('Locked Student');
        $response->assertDontSee('Clear Student');
    }

    public function test_authenticated_user_can_view_create_form(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/students/create');

        $response->assertOk();
    }

    public function test_the_create_form_offers_license_number_and_document_uploads(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/students/create');

        $response->assertOk();
        $response->assertSee('name="license_number"', false);
        $response->assertSee('name="id_document"', false);
        $response->assertSee('name="license_document"', false);
    }

    public function test_the_create_form_wires_up_the_save_button_for_the_payment_clarity_script(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/students/create');

        $response->assertOk();
        // The enrollment-fields partial's script relies on these hooks to
        // relabel the Save button and surface a reassurance note once a
        // payment amount is entered - see resources/views/students/partials/enrollment-fields.blade.php.
        $response->assertSee('id="registration-submit-button"', false);
        $response->assertSee('data-default-label="Register Student"', false);
        $response->assertSee('id="payment-reassurance"', false);
    }

    public function test_the_create_form_is_prefilled_with_a_license_number_from_query_params(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/students/create?license_number=DL-88213');

        $response->assertOk();
        $response->assertSee('value="DL-88213"', false);
    }

    public function test_the_create_form_offers_course_enrollment_to_a_secretary_too(): void
    {
        $secretary = User::factory()->secretary()->create();
        Course::factory()->create(['name' => 'Beginner Training']);

        $response = $this->actingAs($secretary)->get('/students/create');

        $response->assertOk();
        $response->assertSee('Course Enrollment');
        $response->assertSee('Beginner Training');
        $response->assertDontSee('Assigning a training program is Director-only');
    }

    public function test_authenticated_user_can_store_a_student(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 95000]);

        $data = [
            'name' => 'John Smith',
            'email' => 'john.smith@example.com',
            'phone' => '555-0100',
            'address' => '123 Main St',
            'date_of_birth' => '2000-01-15',
            'license_number' => 'LIC-12345',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
            'course_id' => $course->id,
            'amount_paid' => 50000,
            'payment_method' => 'cash',
        ];

        $response = $this->actingAs($user)->post('/students', $data);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('students', [
            'name' => 'John Smith',
            'email' => 'john.smith@example.com',
        ]);

        $student = Student::where('email', 'john.smith@example.com')->firstOrFail();
        $this->assertMatchesRegularExpression('/^CDS-\d{5}$/', $student->student_id_number);
        $response->assertRedirect("/students/{$student->id}");

        $this->assertTrue($student->courses->contains($course->id));
        $this->assertDatabaseHas('payments', [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'amount' => 50000,
            'payment_method' => 'cash',
            'status' => 'paid',
        ]);

        $enrollment = $student->courses->firstWhere('id', $course->id);
        $this->assertSame(45000.0, $enrollment->pivot->balance());
    }

    /**
     * Picking a course without also picking Course Type fails validation
     * and bounces the whole submission back - including the payment that
     * was meant to go with it. On a long form reloaded at the top, that
     * error is easy to miss, which reads as "my payment didn't save" and
     * sends staff to a separate payment screen to "finish" it instead.
     * The redisplayed form must mark the error so it's impossible to miss
     * (see resources/views/layouts/app.blade.php's scroll-to-first-error).
     */
    public function test_submitting_a_course_without_a_course_type_redisplays_the_form_with_a_marked_error(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create();

        $response = $this->actingAs($user)->from('/students/create')->post('/students', [
            'name' => 'Jane Doe',
            'phone' => '555-0199',
            'date_of_birth' => '2000-01-15',
            'email' => 'jane@example.com',
            'enrollment_date' => now()->toDateString(),
            'course_id' => $course->id,
            'amount_paid' => 50000,
            'payment_method' => 'cash',
        ]);

        $response->assertSessionHasErrors('course_type');
        $response->assertRedirect('/students/create');
        $this->assertDatabaseMissing('students', ['email' => 'jane@example.com']);

        $this->get('/students/create')->assertSee('data-form-error', false);
    }

    public function test_registering_a_student_always_sets_status_to_active_automatically(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create();

        $response = $this->actingAs($user)->post('/students', [
            'name' => 'Auto Active Student',
            'email' => 'auto.active@example.com',
            'phone' => '555-0100',
            'date_of_birth' => '2000-01-15',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'course_id' => $course->id,
        ]);

        $response->assertSessionHasNoErrors();

        $student = Student::where('email', 'auto.active@example.com')->firstOrFail();
        $this->assertSame('active', $student->status);
    }

    public function test_the_registration_form_does_not_offer_a_manual_status_field(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/students/create');

        $response->assertOk();
        $response->assertDontSee('name="status"', false);
    }

    public function test_registering_into_a_weekend_course_gives_a_seven_day_payment_grace_period(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 95000, 'schedule' => 'weekend']);

        $data = [
            'name' => 'Weekend Student',
            'email' => 'weekend.student@example.com',
            'phone' => '555-0100',
            'address' => '123 Main St',
            'date_of_birth' => '2000-01-15',
            'license_number' => 'LIC-99999',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
            'course_id' => $course->id,
            'amount_paid' => 47500,
            'payment_method' => 'cash',
        ];

        $response = $this->actingAs($user)->post('/students', $data);

        $response->assertSessionHasNoErrors();

        $student = Student::where('email', 'weekend.student@example.com')->firstOrFail();
        $enrollment = $student->courses->firstWhere('id', $course->id);

        $this->assertSame(now()->addDays(7)->toDateString(), $enrollment->pivot->due_date->toDateString());

        // Balance is still owed a week later: the enrollment should now be overdue and locked.
        $this->travel(8)->days();
        $enrollment->pivot->refreshStatus();

        $this->assertTrue($enrollment->pivot->fresh()->isOverdue());
        $this->assertSame('locked', $enrollment->pivot->fresh()->status);
        $this->assertSame('overdue_balance', $enrollment->pivot->fresh()->locked_reason);
    }

    public function test_starting_double_period_immediately_shortens_the_payment_grace_period_to_two_days(): void
    {
        $user = User::factory()->create();
        // A 4-week weekday course would normally get a 4-day grace period.
        $course = Course::factory()->create(['fee' => 95000, 'schedule' => 'weekday', 'duration_weeks' => 4]);

        $data = [
            'name' => 'Double Period Student',
            'email' => 'double.period@example.com',
            'phone' => '555-0100',
            'address' => '123 Main St',
            'date_of_birth' => '2000-01-15',
            'license_number' => 'LIC-88888',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
            'course_id' => $course->id,
            'starts_double_period' => '1',
            'amount_paid' => 47500,
            'payment_method' => 'cash',
        ];

        $response = $this->actingAs($user)->post('/students', $data);

        $response->assertSessionHasNoErrors();

        $student = Student::where('email', 'double.period@example.com')->firstOrFail();
        $enrollment = $student->courses->firstWhere('id', $course->id);

        $this->assertSame(now()->addDays(2)->toDateString(), $enrollment->pivot->due_date->toDateString());
    }

    public function test_starting_double_period_has_no_effect_on_a_weekend_courses_grace_period(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 95000, 'schedule' => 'weekend']);

        $data = [
            'name' => 'Weekend Double Period Student',
            'email' => 'weekend.double.period@example.com',
            'phone' => '555-0100',
            'address' => '123 Main St',
            'date_of_birth' => '2000-01-15',
            'license_number' => 'LIC-77777',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
            'course_id' => $course->id,
            'starts_double_period' => '1',
            'amount_paid' => 47500,
            'payment_method' => 'cash',
        ];

        $response = $this->actingAs($user)->post('/students', $data);

        $response->assertSessionHasNoErrors();

        $student = Student::where('email', 'weekend.double.period@example.com')->firstOrFail();
        $enrollment = $student->courses->firstWhere('id', $course->id);

        // Still the weekend course's normal 7-day grace period, not the 2-day double-period rule.
        $this->assertSame(now()->addDays(7)->toDateString(), $enrollment->pivot->due_date->toDateString());
    }

    public function test_registering_a_student_without_an_initial_payment_still_creates_the_enrollment(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 95000]);

        $data = [
            'name' => 'Grace Okoro',
            'email' => 'grace.okoro@example.com',
            'phone' => '555-0100',
            'date_of_birth' => '2000-01-15',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
            'course_id' => $course->id,
        ];

        $response = $this->actingAs($user)->post('/students', $data);

        $response->assertSessionHasNoErrors();

        $student = Student::where('email', 'grace.okoro@example.com')->firstOrFail();
        $this->assertTrue($student->courses->contains($course->id));
        $this->assertDatabaseCount('payments', 0);

        $enrollment = $student->courses->firstWhere('id', $course->id);
        $this->assertSame(95000.0, $enrollment->pivot->balance());
    }

    public function test_registering_a_student_locks_in_the_courses_current_fee(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 95000]);

        $this->actingAs($user)->post('/students', [
            'name' => 'Early Bird',
            'email' => 'early.bird@example.com',
            'phone' => '555-0100',
            'date_of_birth' => '2000-01-15',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
            'course_id' => $course->id,
        ])->assertSessionHasNoErrors();

        // The school raises the course's price after the first student enrolled.
        $course->update(['fee' => 120000]);

        $this->actingAs($user)->post('/students', [
            'name' => 'Late Comer',
            'email' => 'late.comer@example.com',
            'phone' => '555-0100',
            'date_of_birth' => '2000-01-15',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
            'course_id' => $course->id,
        ])->assertSessionHasNoErrors();

        $earlyBird = Student::where('email', 'early.bird@example.com')->firstOrFail();
        $lateComer = Student::where('email', 'late.comer@example.com')->firstOrFail();

        $this->assertSame(95000.0, $earlyBird->courses->first()->pivot->fee());
        $this->assertSame(120000.0, $lateComer->courses->first()->pivot->fee());
    }

    public function test_registering_a_student_into_a_course_with_certificate_fees_charges_for_them_automatically(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create([
            'fee' => 95000,
            'online_certificate_fee' => 20000,
            'student_certificate_fee' => 1000,
        ]);

        $this->actingAs($user)->post('/students', [
            'name' => 'Certificate Student',
            'email' => 'certificate.student@example.com',
            'phone' => '555-0100',
            'date_of_birth' => '2000-01-15',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
            'course_id' => $course->id,
        ])->assertSessionHasNoErrors();

        $student = Student::where('email', 'certificate.student@example.com')->firstOrFail();
        $enrollment = $student->courses->first()->pivot;

        $this->assertSame(20000.0, (float) $enrollment->online_certificate_fee);
        $this->assertSame(1000.0, (float) $enrollment->student_certificate_fee);
    }

    public function test_registering_a_student_into_a_course_without_certificate_fees_charges_for_none(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 95000]);

        $this->actingAs($user)->post('/students', [
            'name' => 'No Certificate Student',
            'email' => 'no.certificate.student@example.com',
            'phone' => '555-0100',
            'date_of_birth' => '2000-01-15',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
            'course_id' => $course->id,
        ])->assertSessionHasNoErrors();

        $student = Student::where('email', 'no.certificate.student@example.com')->firstOrFail();
        $enrollment = $student->courses->first()->pivot;

        $this->assertNull($enrollment->online_certificate_fee);
        $this->assertNull($enrollment->student_certificate_fee);
    }

    public function test_storing_a_student_rejects_an_enrollment_date_other_than_today(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create();

        $response = $this->actingAs($user)->post('/students', [
            'name' => 'John Smith',
            'email' => 'john.smith@example.com',
            'phone' => '555-0100',
            'date_of_birth' => '2000-01-15',
            'course_type' => 'manual',
            'enrollment_date' => now()->addDay()->toDateString(),
            'status' => 'active',
            'course_id' => $course->id,
        ]);

        $response->assertSessionHasErrors('enrollment_date');
        $this->assertDatabaseCount('students', 0);
    }

    public function test_storing_a_student_requires_a_course(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/students', [
            'name' => 'John Smith',
            'email' => 'john.smith@example.com',
            'phone' => '555-0100',
            'date_of_birth' => '2000-01-15',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
        ]);

        $response->assertSessionHasErrors('course_id');
        $this->assertDatabaseCount('students', 0);
    }

    public function test_a_secretary_can_register_a_student_and_enroll_them_in_a_course(): void
    {
        $secretary = User::factory()->secretary()->create();
        $course = Course::factory()->create(['fee' => 95000]);

        $response = $this->actingAs($secretary)->post('/students', [
            'name' => 'John Smith',
            'email' => 'john.smith@example.com',
            'phone' => '555-0100',
            'date_of_birth' => '2000-01-15',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
            'course_id' => $course->id,
        ]);

        $response->assertSessionHasNoErrors();
        $student = Student::where('email', 'john.smith@example.com')->firstOrFail();
        $this->assertTrue($student->courses->isNotEmpty());
        $this->assertSame(95000.0, (float) $student->courses->first()->pivot->fee);
    }

    public function test_storing_a_student_requires_a_payment_method_when_an_amount_is_paid(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 95000]);

        $response = $this->actingAs($user)->post('/students', [
            'name' => 'John Smith',
            'email' => 'john.smith@example.com',
            'phone' => '555-0100',
            'date_of_birth' => '2000-01-15',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
            'course_id' => $course->id,
            'amount_paid' => 50000,
        ]);

        $response->assertSessionHasErrors('payment_method');
        $this->assertDatabaseCount('students', 0);
    }

    public function test_authenticated_user_can_store_a_student_with_the_full_registration_form_fields(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 95000]);

        $data = [
            'course_id' => $course->id,
            'name' => 'Amaka Obi',
            'email' => 'amaka@example.com',
            'phone' => '555-0100',
            'address' => '123 Main St',
            'date_of_birth' => '2000-01-15',
            'mother_maiden_name' => 'Chidinma Eze',
            'sex' => 'female',
            'blood_group' => 'O+',
            'height' => '165.5',
            'state_of_origin' => 'Rivers',
            'local_government_area' => 'Port Harcourt',
            'occupation' => 'business',
            'next_of_kin_name' => 'Chinedu Obi',
            'next_of_kin_address' => '456 Kin St',
            'next_of_kin_phone' => '555-0199',
            'next_of_kin_email' => 'chinedu@example.com',
            'course_type' => 'manual',
            'vehicle_class' => 'light',
            'has_driving_experience' => '0',
            'wears_glasses' => '1',
            'referral_source' => 'other',
            'referral_source_other' => 'Word of mouth',
            'photo' => UploadedFile::fake()->image('passport.jpg'),
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
        ];

        $response = $this->actingAs($user)->post('/students', $data);

        $response->assertSessionHasNoErrors();

        $student = Student::where('email', 'amaka@example.com')->firstOrFail();
        $response->assertRedirect("/students/{$student->id}");
        $this->assertSame('Chidinma Eze', $student->mother_maiden_name);
        $this->assertSame('female', $student->sex);
        $this->assertSame('O+', $student->blood_group);
        $this->assertSame('165.5', (string) $student->height);
        $this->assertSame('Rivers', $student->state_of_origin);
        $this->assertSame('Port Harcourt', $student->local_government_area);
        $this->assertSame('business', $student->occupation);
        $this->assertSame('Chinedu Obi', $student->next_of_kin_name);
        $this->assertSame('456 Kin St', $student->next_of_kin_address);
        $this->assertSame('555-0199', $student->next_of_kin_phone);
        $this->assertSame('chinedu@example.com', $student->next_of_kin_email);
        $this->assertSame('light', $student->vehicle_class);
        $this->assertFalse($student->has_driving_experience);
        $this->assertTrue($student->wears_glasses);
        $this->assertSame('other', $student->referral_source);
        $this->assertSame('Word of mouth', $student->referral_source_other);
        $this->assertNotNull($student->photo_path);
        Storage::disk('public')->assertExists($student->photo_path);
    }

    public function test_updating_a_student_with_a_new_photo_deletes_the_old_one(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $student = Student::factory()->create(['photo_path' => 'student-photos/old.jpg']);
        Storage::disk('public')->put('student-photos/old.jpg', 'old-contents');

        $response = $this->actingAs($user)->put("/students/{$student->id}", [
            'name' => $student->name,
            'email' => $student->email,
            'phone' => $student->phone,
            'date_of_birth' => $student->date_of_birth->format('Y-m-d'),
            'course_type' => $student->course_type,
            'enrollment_date' => $student->enrollment_date->format('Y-m-d'),
            'status' => $student->status,
            'photo' => UploadedFile::fake()->image('new.jpg'),
        ]);

        $response->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing('student-photos/old.jpg');
        $newPath = $student->fresh()->photo_path;
        $this->assertNotSame('student-photos/old.jpg', $newPath);
        Storage::disk('public')->assertExists($newPath);
    }

    public function test_authenticated_user_can_upload_identification_and_licence_documents_when_storing_a_student(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 95000]);

        $response = $this->actingAs($user)->post('/students', [
            'course_id' => $course->id,
            'name' => 'Amaka Obi',
            'email' => 'amaka@example.com',
            'phone' => '555-0100',
            'date_of_birth' => '2000-01-15',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
            'license_number' => 'LIC-12345',
            'id_document' => UploadedFile::fake()->image('id.jpg'),
            'license_document' => UploadedFile::fake()->create('license.pdf', 100),
        ]);

        $response->assertSessionHasNoErrors();

        $student = Student::where('email', 'amaka@example.com')->firstOrFail();
        $this->assertSame('LIC-12345', $student->license_number);
        $this->assertNotNull($student->id_document_path);
        $this->assertNotNull($student->license_document_path);
        Storage::disk('public')->assertExists($student->id_document_path);
        Storage::disk('public')->assertExists($student->license_document_path);
    }

    public function test_updating_a_student_with_a_new_id_document_deletes_the_old_one(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $student = Student::factory()->create(['id_document_path' => 'student-documents/old-id.jpg']);
        Storage::disk('public')->put('student-documents/old-id.jpg', 'old-contents');

        $response = $this->actingAs($user)->put("/students/{$student->id}", [
            'name' => $student->name,
            'email' => $student->email,
            'phone' => $student->phone,
            'date_of_birth' => $student->date_of_birth->format('Y-m-d'),
            'course_type' => $student->course_type,
            'enrollment_date' => $student->enrollment_date->format('Y-m-d'),
            'status' => $student->status,
            'id_document' => UploadedFile::fake()->image('new-id.jpg'),
        ]);

        $response->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing('student-documents/old-id.jpg');
        $newPath = $student->fresh()->id_document_path;
        $this->assertNotSame('student-documents/old-id.jpg', $newPath);
        Storage::disk('public')->assertExists($newPath);
    }

    public function test_updating_a_student_with_a_new_licence_document_deletes_the_old_one(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $student = Student::factory()->create(['license_document_path' => 'student-documents/old-license.pdf']);
        Storage::disk('public')->put('student-documents/old-license.pdf', 'old-contents');

        $response = $this->actingAs($user)->put("/students/{$student->id}", [
            'name' => $student->name,
            'email' => $student->email,
            'phone' => $student->phone,
            'date_of_birth' => $student->date_of_birth->format('Y-m-d'),
            'course_type' => $student->course_type,
            'enrollment_date' => $student->enrollment_date->format('Y-m-d'),
            'status' => $student->status,
            'license_document' => UploadedFile::fake()->create('new-license.pdf', 100),
        ]);

        $response->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing('student-documents/old-license.pdf');
        $newPath = $student->fresh()->license_document_path;
        $this->assertNotSame('student-documents/old-license.pdf', $newPath);
        Storage::disk('public')->assertExists($newPath);
    }

    public function test_a_document_must_be_an_image_or_pdf(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 95000]);

        $response = $this->actingAs($user)->post('/students', [
            'course_id' => $course->id,
            'name' => 'Amaka Obi',
            'email' => 'amaka@example.com',
            'phone' => '555-0100',
            'date_of_birth' => '2000-01-15',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
            'id_document' => UploadedFile::fake()->create('id.exe', 100),
        ]);

        $response->assertSessionHasErrors('id_document');
        $this->assertDatabaseMissing('students', ['email' => 'amaka@example.com']);
    }

    public function test_deleting_a_student_removes_its_uploaded_documents(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $student = Student::factory()->create([
            'photo_path' => 'student-photos/photo.jpg',
            'id_document_path' => 'student-documents/id.jpg',
            'license_document_path' => 'student-documents/license.pdf',
        ]);
        Storage::disk('public')->put('student-photos/photo.jpg', 'contents');
        Storage::disk('public')->put('student-documents/id.jpg', 'contents');
        Storage::disk('public')->put('student-documents/license.pdf', 'contents');

        $this->actingAs($user)->delete("/students/{$student->id}")->assertRedirect('/students');

        Storage::disk('public')->assertMissing('student-photos/photo.jpg');
        Storage::disk('public')->assertMissing('student-documents/id.jpg');
        Storage::disk('public')->assertMissing('student-documents/license.pdf');
    }

    public function test_the_documents_tab_shows_uploaded_documents_and_licence_number(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create([
            'license_number' => 'LIC-98765',
            'id_document_path' => 'student-documents/id.jpg',
            'license_document_path' => 'student-documents/license.pdf',
        ]);

        $response = $this->actingAs($user)->get("/students/{$student->id}");

        $response->assertOk();
        $response->assertSee('LIC-98765');
        $response->assertSee(Storage::url('student-documents/id.jpg'), false);
        $response->assertSee(Storage::url('student-documents/license.pdf'), false);
    }

    public function test_storing_a_student_rejects_a_local_government_area_that_does_not_belong_to_the_state(): void
    {
        $user = User::factory()->create();

        $data = [
            'name' => 'Bola Ade',
            'email' => 'bola@example.com',
            'phone' => '555-0100',
            'date_of_birth' => '2000-01-15',
            'state_of_origin' => 'Rivers',
            'local_government_area' => 'Ikeja',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
        ];

        $response = $this->actingAs($user)->post('/students', $data);

        $response->assertSessionHasErrors('local_government_area');
        $this->assertDatabaseCount('students', 0);
    }

    public function test_storing_a_student_rejects_an_unrecognized_state_of_origin(): void
    {
        $user = User::factory()->create();

        $data = [
            'name' => 'Bola Ade',
            'email' => 'bola@example.com',
            'phone' => '555-0100',
            'date_of_birth' => '2000-01-15',
            'state_of_origin' => 'Atlantis',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
        ];

        $response = $this->actingAs($user)->post('/students', $data);

        $response->assertSessionHasErrors('state_of_origin');
        $this->assertDatabaseCount('students', 0);
    }

    public function test_each_student_gets_a_unique_sequential_id_number(): void
    {
        $first = Student::factory()->create();
        $second = Student::factory()->create();

        $this->assertNotSame($first->student_id_number, $second->student_id_number);
        $this->assertSame("CDS-{$this->pad($first->id)}", $first->student_id_number);
        $this->assertSame("CDS-{$this->pad($second->id)}", $second->student_id_number);
    }

    protected function pad(int $id): string
    {
        return str_pad((string) $id, 5, '0', STR_PAD_LEFT);
    }

    public function test_storing_a_student_requires_valid_data(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/students', [
            'name' => '',
            'email' => 'not-an-email',
            'phone' => '',
            'date_of_birth' => '',
            'course_type' => 'invalid-course',
            'enrollment_date' => '',
        ]);

        $response->assertSessionHasErrors([
            'name', 'email', 'phone', 'date_of_birth', 'course_type', 'enrollment_date', 'course_id',
        ]);

        $this->assertDatabaseCount('students', 0);
    }

    public function test_storing_a_student_requires_unique_email(): void
    {
        $user = User::factory()->create();
        $existing = Student::factory()->create(['email' => 'duplicate@example.com']);

        $response = $this->actingAs($user)->post('/students', [
            'name' => 'New Student',
            'email' => 'duplicate@example.com',
            'phone' => '555-0100',
            'date_of_birth' => '2000-01-15',
            'course_type' => 'manual',
            'enrollment_date' => now()->toDateString(),
            'status' => 'active',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('students', 1);
    }

    public function test_authenticated_user_can_view_a_student(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();

        $response = $this->actingAs($user)->get("/students/{$student->id}");

        $response->assertOk();
        $response->assertSee($student->name);
    }

    public function test_student_page_shows_enrolled_courses(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['name' => 'Defensive Driving 101']);
        $student->courses()->attach($course);

        $response = $this->actingAs($user)->get("/students/{$student->id}");

        $response->assertOk();
        $response->assertSee('Defensive Driving 101');
    }

    public function test_student_page_shows_why_a_locked_enrollment_is_locked(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['fee' => 100]);
        $student->courses()->attach($course->id, [
            'enrolled_at' => now()->subDays(10),
            'due_date' => now()->subDays(6),
            'status' => 'locked',
            'locked_reason' => 'overdue_balance',
        ]);

        $response = $this->actingAs($user)->get("/students/{$student->id}");

        $response->assertOk();
        $response->assertSee('Overdue Balance');
    }

    public function test_student_page_shows_training_progress_for_each_enrolled_course(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['name' => 'Two Week Program', 'duration_weeks' => 2]);
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);
        for ($day = 1; $day <= 3; $day++) {
            Attendance::factory()->create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'date' => now()->subDays($day)->toDateString(),
                'status' => 'present',
                'duration' => 1,
            ]);
        }

        $response = $this->actingAs($user)->get("/students/{$student->id}");

        $response->assertOk();
        $response->assertSee('Training Progress');
        $response->assertSee('Two Week Program');
        // 2-week program = 10 total days, 3 attended, 7 remaining, 30% complete.
        $response->assertSee('3 / 10');
        $response->assertSee('7');
        $response->assertSee('30%');
    }

    public function test_the_show_page_eager_loads_each_attendances_course(): void
    {
        $student = Student::factory()->create();
        $course = Course::factory()->create();
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);
        Attendance::factory()->create(['student_id' => $student->id, 'course_id' => $course->id, 'status' => 'present']);

        // Calls the real controller action directly (not a re-declared
        // eager-load closure) and inspects the view data without rendering
        // Blade, so this stays tied to StudentController::show() itself.
        // The training-login table reads $attendance->course for every row
        // (resources/views/students/show.blade.php) - if that relation
        // isn't eager-loaded, each row triggers its own query.
        $view = app(StudentController::class)->show($student->fresh());

        $this->assertTrue($view->getData()['student']->attendances->first()->relationLoaded('course'));
    }

    public function test_a_director_can_edit_or_delete_a_training_login_from_the_students_page(): void
    {
        $director = User::factory()->director()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create();
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);
        $attendance = Attendance::factory()->create(['student_id' => $student->id, 'course_id' => $course->id]);

        $response = $this->actingAs($director)->get("/students/{$student->id}");

        $response->assertOk();
        $response->assertSee(route('attendances.edit', $attendance).'?redirect_to=student', false);
        $response->assertSee(route('attendances.destroy', $attendance), false);
    }

    public function test_a_non_privileged_user_cannot_edit_or_delete_a_training_login_from_the_students_page(): void
    {
        $admin = User::factory()->admin()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create();
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);
        $attendance = Attendance::factory()->create(['student_id' => $student->id, 'course_id' => $course->id]);

        $response = $this->actingAs($admin)->get("/students/{$student->id}");

        $response->assertOk();
        $response->assertDontSee(route('attendances.edit', $attendance).'?redirect_to=student', false);
        $response->assertDontSee(route('attendances.destroy', $attendance), false);
    }

    public function test_the_quick_training_login_form_on_the_students_page_offers_active_vehicles(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create();
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);
        Vehicle::factory()->create(['name' => 'Toyota Corolla', 'plate_number' => 'ABC-123XY', 'status' => 'active']);
        Vehicle::factory()->create(['name' => 'Retired Van', 'plate_number' => 'OLD-999ZZ', 'status' => 'inactive']);

        $response = $this->actingAs($user)->get("/students/{$student->id}");

        $response->assertOk();
        $response->assertSee('Toyota Corolla (ABC-123XY)');
        $response->assertDontSee('Retired Van');
    }

    public function test_student_page_shows_an_issued_certificate(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['name' => 'Beginner Program']);
        $certificate = Certificate::factory()->create(['student_id' => $student->id, 'course_id' => $course->id]);

        $response = $this->actingAs($user)->get("/students/{$student->id}");

        $response->assertOk();
        $response->assertSee('Certificates');
        $response->assertSee($certificate->certificate_number);
        $response->assertSee('Beginner Program');
        $response->assertSee(route('certificates.show', $certificate), false);
    }

    public function test_student_page_shows_no_certificates_issued_yet_when_there_are_none(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();

        $response = $this->actingAs($user)->get("/students/{$student->id}");

        $response->assertOk();
        $response->assertSee('No certificates issued yet.');
    }

    public function test_student_page_shows_the_financial_overview(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['fee' => 1000]);
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active', 'fee' => 1000]);
        Payment::factory()->create(['student_id' => $student->id, 'course_id' => $course->id, 'amount' => 400, 'status' => 'paid']);

        $response = $this->actingAs($user)->get("/students/{$student->id}");

        $response->assertOk();
        // Charges 1000, paid 400, outstanding 600.
        $response->assertSeeInOrder(['Total Charges', '1,000.00', 'Total Paid', '400.00', 'Total Outstanding', '600.00']);
        $response->assertSee('Part Payment');
    }

    public function test_the_financial_overview_includes_certificate_fees_and_flat_services(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['fee' => 95000, 'online_certificate_fee' => 20000, 'student_certificate_fee' => 1000]);
        $student->courses()->attach($course->id, [
            'enrolled_at' => now(),
            'status' => 'active',
            'fee' => 95000,
            'online_certificate_fee' => 20000,
            'student_certificate_fee' => 1000,
        ]);
        $service = Service::factory()->create(['name' => "Learner's Permit", 'price' => 6000]);
        $student->studentServices()->create(['service_id' => $service->id, 'price' => 6000]);

        $response = $this->actingAs($user)->get("/students/{$student->id}");

        $response->assertOk();
        $response->assertSee('Online Certificate — '.$course->name);
        $response->assertSee('Student Certificate — '.$course->name);
        $response->assertSee("Learner's Permit");
        // Total charges: 95000 + 20000 + 1000 + 6000 = 122000.
        $response->assertSee('122,000.00');
    }

    public function test_a_balance_payment_button_appears_next_to_the_financial_overview_while_a_balance_is_owed(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['fee' => 1000]);
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active', 'fee' => 1000]);

        $response = $this->actingAs($user)->get("/students/{$student->id}");

        $response->assertOk();
        $response->assertSee('Balance Payment');
        $response->assertSee(route('payments.record.create', ['student_id' => $student->id]));
    }

    public function test_no_balance_payment_button_appears_once_fully_paid(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['fee' => 1000]);
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active', 'fee' => 1000]);
        Payment::factory()->create(['student_id' => $student->id, 'course_id' => $course->id, 'amount' => 1000, 'status' => 'paid']);

        $response = $this->actingAs($user)->get("/students/{$student->id}");

        $response->assertOk();
        $response->assertDontSee('Balance Payment');
    }

    public function test_each_outstanding_charge_row_gets_its_own_balance_payment_link(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['fee' => 1000]);
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active', 'fee' => 1000]);
        $enrollment = $student->courses()->first()->pivot;

        $response = $this->actingAs($user)->get("/students/{$student->id}");

        $response->assertOk();
        $response->assertSee(route('payments.record.create', [
            'student_id' => $student->id,
            'charge_type' => 'training',
            'charge_id' => $enrollment->id,
        ]));
    }

    public function test_a_fully_paid_charge_row_gets_no_balance_payment_link(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['fee' => 1000]);
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active', 'fee' => 1000]);
        $enrollment = $student->courses()->first()->pivot;
        Payment::factory()->create(['student_id' => $student->id, 'course_id' => $course->id, 'amount' => 1000, 'status' => 'paid']);

        $response = $this->actingAs($user)->get("/students/{$student->id}");

        $response->assertOk();
        $response->assertDontSee(route('payments.record.create', [
            'student_id' => $student->id,
            'charge_type' => 'training',
            'charge_id' => $enrollment->id,
        ]));
    }

    public function test_authenticated_user_can_view_edit_form(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();

        $response = $this->actingAs($user)->get("/students/{$student->id}/edit");

        $response->assertOk();
        $response->assertSee($student->name);
    }

    public function test_authenticated_user_can_update_a_student(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Old Name']);

        $response = $this->actingAs($user)->put("/students/{$student->id}", [
            'name' => 'New Name',
            'email' => $student->email,
            'phone' => $student->phone,
            'date_of_birth' => $student->date_of_birth->format('Y-m-d'),
            'license_number' => $student->license_number,
            'course_type' => $student->course_type,
            'enrollment_date' => $student->enrollment_date->format('Y-m-d'),
            'status' => 'completed',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect('/students');

        $this->assertSame('New Name', $student->fresh()->name);
        $this->assertSame('completed', $student->fresh()->status);
    }

    public function test_updating_a_student_rejects_a_future_enrollment_date(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();

        $response = $this->actingAs($user)->put("/students/{$student->id}", [
            'name' => $student->name,
            'email' => $student->email,
            'phone' => $student->phone,
            'date_of_birth' => $student->date_of_birth->format('Y-m-d'),
            'course_type' => $student->course_type,
            'enrollment_date' => now()->addDay()->toDateString(),
            'status' => $student->status,
        ]);

        $response->assertSessionHasErrors('enrollment_date');
        $this->assertNotSame(now()->addDay()->toDateString(), $student->fresh()->enrollment_date->toDateString());
    }

    public function test_authenticated_user_can_delete_a_student(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();

        $response = $this->actingAs($user)->delete("/students/{$student->id}");

        $response->assertRedirect('/students');
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_deleting_a_student_with_app_access_also_deletes_their_login_account(): void
    {
        // Regression test: leaving the login account behind (pointing at a
        // deleted student) used to crash the student's next dashboard visit
        // with a 500, since role-based middleware only checks the account's
        // role column, not whether the student relation still resolves.
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $this->actingAs($user)->post(route('students.access.store', $student));
        $studentUserId = $student->refresh()->user_id;
        $this->assertNotNull($studentUserId);

        $response = $this->actingAs($user)->delete("/students/{$student->id}");

        $response->assertRedirect('/students');
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
        $this->assertDatabaseMissing('users', ['id' => $studentUserId]);
    }

    public function test_a_secretary_cannot_change_any_field_on_an_already_registered_student(): void
    {
        $secretary = User::factory()->secretary()->create();
        $student = Student::factory()->create([
            'name' => 'Original Name',
            'phone' => '555-0000',
            'date_of_birth' => '1995-05-05',
            'address' => 'Old Address',
            'license_number' => 'ORIGINAL-LICENSE',
        ]);

        $response = $this->actingAs($secretary)->put("/students/{$student->id}", [
            'name' => 'Tampered Name',
            'email' => $student->email,
            'phone' => '555-9999',
            'date_of_birth' => '2001-01-01',
            'address' => 'New Address',
            'license_number' => 'TAMPERED-LICENSE',
            'course_type' => $student->course_type,
            'enrollment_date' => $student->enrollment_date->format('Y-m-d'),
            'status' => 'withdrawn',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect('/students');

        $student->refresh();
        $this->assertSame('Original Name', $student->name);
        $this->assertSame('555-0000', $student->phone);
        $this->assertSame('1995-05-05', $student->date_of_birth->toDateString());
        // Every other field is Director-only too - a Secretary's changes
        // are silently discarded, not just the original name/phone/DOB.
        $this->assertSame('Old Address', $student->address);
        $this->assertSame('ORIGINAL-LICENSE', $student->license_number);
        $this->assertNotSame('withdrawn', $student->status);
    }

    public function test_a_director_can_still_change_a_students_previously_unlocked_fields(): void
    {
        $director = User::factory()->director()->create();
        $student = Student::factory()->create(['address' => 'Old Address']);

        $response = $this->actingAs($director)->put("/students/{$student->id}", [
            'name' => $student->name,
            'email' => $student->email,
            'phone' => $student->phone,
            'date_of_birth' => $student->date_of_birth->format('Y-m-d'),
            'address' => 'New Address',
            'course_type' => $student->course_type,
            'enrollment_date' => $student->enrollment_date->format('Y-m-d'),
            'status' => $student->status,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertSame('New Address', $student->fresh()->address);
    }

    public function test_a_director_can_change_a_students_locked_fields_and_it_is_logged(): void
    {
        $director = User::factory()->director()->create();
        $student = Student::factory()->create([
            'name' => 'Original Name',
            'phone' => '555-0000',
            'date_of_birth' => '1995-05-05',
        ]);

        $this->actingAs($director)->put("/students/{$student->id}", [
            'name' => 'New Name',
            'email' => $student->email,
            'phone' => '555-1234',
            'date_of_birth' => '2001-01-01',
            'course_type' => $student->course_type,
            'enrollment_date' => $student->enrollment_date->format('Y-m-d'),
            'status' => $student->status,
        ])->assertSessionHasNoErrors();

        $student->refresh();
        $this->assertSame('New Name', $student->name);
        $this->assertSame('555-1234', $student->phone);
        $this->assertSame('2001-01-01', $student->date_of_birth->toDateString());

        $this->assertDatabaseHas('activity_logs', [
            'description' => "Changed {$student->name}'s Name: Original Name → New Name",
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'description' => "Changed {$student->name}'s Phone: 555-0000 → 555-1234",
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'description' => "Changed {$student->name}'s Date of Birth: 1995-05-05 → 2001-01-01",
        ]);
    }

    public function test_a_secretarys_edit_form_shows_locked_fields_as_read_only_with_a_correction_link(): void
    {
        $secretary = User::factory()->secretary()->create();
        $student = Student::factory()->create(['name' => 'Jane Roe']);

        $response = $this->actingAs($secretary)->get("/students/{$student->id}/edit");

        $response->assertOk();
        $response->assertSee('Director-controlled information');
        $response->assertSee('Request a Correction');
        // A hidden input carries the unchanged value (so the rest of the
        // form still validates), but the editable text input is gone.
        $response->assertDontSee('<input id="name"', false);
        $response->assertSee('type="hidden" name="name"', false);
    }

    public function test_a_directors_edit_form_shows_locked_fields_as_normal_inputs(): void
    {
        $director = User::factory()->director()->create();
        $student = Student::factory()->create();

        $response = $this->actingAs($director)->get("/students/{$student->id}/edit");

        $response->assertOk();
        $response->assertDontSee('Director-controlled information');
        $response->assertSee('name="name"', false);
    }

    public function test_the_index_shows_a_sponsoring_company_badge_for_a_corporate_sponsored_student(): void
    {
        $user = User::factory()->create();
        $company = CorporateCompany::factory()->create(['name' => 'Arco Worldwide']);
        $student = Student::factory()->create(['name' => 'Sponsored Driver', 'corporate_company_id' => $company->id]);
        $this->enrollInCourse($student);

        $response = $this->actingAs($user)->get('/students');

        $response->assertOk();
        $response->assertSee('Sponsored Driver');
        $response->assertSee('Arco Worldwide');
    }

    public function test_the_show_page_flags_a_corporate_sponsored_student_whose_company_has_an_overdue_invoice(): void
    {
        $user = User::factory()->create();
        $company = CorporateCompany::factory()->create(['name' => 'Arco Worldwide']);
        CorporateInvoice::factory()->create([
            'corporate_company_id' => $company->id,
            'status' => 'sent',
            'due_date' => now()->subWeek()->toDateString(),
        ]);
        $student = Student::factory()->create(['corporate_company_id' => $company->id]);

        $response = $this->actingAs($user)->get("/students/{$student->id}");

        $response->assertOk();
        $response->assertSee('Sponsored by Arco Worldwide');
        $response->assertSee("This company's invoice is overdue");
    }

    public function test_the_show_page_does_not_flag_a_corporate_sponsored_student_whose_company_is_current(): void
    {
        $user = User::factory()->create();
        $company = CorporateCompany::factory()->create(['name' => 'Arco Worldwide']);
        $student = Student::factory()->create(['corporate_company_id' => $company->id]);

        $response = $this->actingAs($user)->get("/students/{$student->id}");

        $response->assertOk();
        $response->assertSee('Sponsored by Arco Worldwide');
        $response->assertDontSee('invoice is overdue');
    }

    /**
     * The default Students index only shows students actually enrolled in
     * a course (see StudentController::index()) - a bare factory student
     * has no course by default, so any test exercising that index needs
     * one attached to actually show up.
     */
    public function test_authenticated_user_can_export_students_as_csv(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Toyin Exporter']);
        $this->enrollInCourse($student);

        $response = $this->actingAs($user)->get('/students/export');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Toyin Exporter', $response->streamedContent());
    }

    public function test_authenticated_user_can_export_students_as_pdf(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Toyin Exporter']);
        $this->enrollInCourse($student);

        $response = $this->actingAs($user)->get('/students/export-pdf');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    protected function enrollInCourse(Student $student): void
    {
        $student->courses()->attach(Course::factory()->create()->id, ['enrolled_at' => now(), 'status' => 'active']);
    }
}
