<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Models\Service;
use App\Models\ServiceApplicant;
use App\Models\ServiceApplication;
use App\Models\Student;
use App\Models\StudentService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * The standalone Driver's License, Learner's Permit, Online Certificate
 * and School Certificate sections. An already-enrolled student buying one
 * of these services is
 * still billed through StudentService (the "existing" mode), since that
 * purchase belongs on their student profile. Everyone else goes through
 * ServiceApplicant/ServiceApplication instead - a separate identity from
 * Student, so a license-only visitor is never treated as a "driving
 * student" - see ServiceApplicationController and ServiceApplicant.
 *
 * Clicking into a section lands on a combined register-and-pay form
 * (index), not the applicant list (applicants) - staff can charge and pay
 * for the service in one submission.
 */
class ServiceApplicationTest extends TestCase
{
    use RefreshDatabase;

    protected function chargeFor(Student $student, Service $service, array $overrides = []): StudentService
    {
        return $student->studentServices()->create(array_merge([
            'service_id' => $service->id,
            'price' => $service->price,
        ], $overrides));
    }

    protected function newApplicantPayload(array $overrides = []): array
    {
        return array_merge([
            'mode' => 'new_applicant',
            'name' => 'Okoro Emeka',
            'email' => 'okoro.emeka@example.com',
            'phone' => '08011112222',
            'date_of_birth' => '1990-01-01',
            'amount' => '50000',
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
        ], $overrides);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/driver-license')->assertRedirect('/login');
        $this->get('/driver-license/applicants')->assertRedirect('/login');
        $this->get('/learners-permit')->assertRedirect('/login');
        $this->get('/learners-permit/applicants')->assertRedirect('/login');
    }

    public function test_clicking_into_the_section_lands_on_the_registration_form(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Driver's License Processing", 'price' => 50000]);
        $trainee = Student::factory()->create(['name' => 'Existing Chisom']);
        $trainee->courses()->attach(Course::factory()->create()->id, ['enrolled_at' => now(), 'status' => 'active']);

        $response = $this->actingAs($user)->get('/driver-license');

        $response->assertOk();
        $response->assertSee('Existing Chisom');
        $response->assertSee('New Applicant');
        $response->assertSee('Existing Applicant');

        // Regression test: the payment section's fields once silently
        // failed to render at all (an escaped-quote :for/:id binding that
        // Blade couldn't compile, left as an unrecognized custom element
        // the browser just... didn't show, with no error anywhere) - this
        // pins down that the actual <input>s exist and are pre-filled,
        // not just that surrounding static text is present.
        $response->assertSee('id="existing_amount"', false);
        $response->assertSee('value="50000.00"', false);
        $response->assertSee('id="new_applicant_amount"', false);
        $response->assertSee('Register & Record Payment');
    }

    /**
     * Regression test: the "Existing Student" tab is explicitly for
     * students already enrolled in a course ("Already a training student?
     * Select them below") - a walk-in-only registrant (no course
     * enrollment) has no business showing up there, same mix-up already
     * fixed on the main Students list and the dashboard's Total Students
     * tile.
     */
    public function test_the_existing_student_tab_excludes_a_walkin_only_registrant(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Driver's License Processing", 'price' => 50000]);
        Student::factory()->create(['name' => 'Walkin Wale']);
        $trainee = Student::factory()->create(['name' => 'Training Tolu']);
        $trainee->courses()->attach(Course::factory()->create()->id, ['enrolled_at' => now(), 'status' => 'active']);

        $response = $this->actingAs($user)->get('/driver-license');

        $response->assertOk();
        $response->assertSee('Training Tolu');
        $response->assertDontSee('Walkin Wale');
    }

    public function test_registering_a_new_applicant_charges_and_pays_in_one_step(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Driver's License Processing", 'price' => 50000]);

        $response = $this->actingAs($user)->post('/driver-license', $this->newApplicantPayload());

        $response->assertSessionHasNoErrors();

        $applicant = ServiceApplicant::where('phone', '08011112222')->firstOrFail();
        $this->assertSame('Okoro Emeka', $applicant->name);
        $this->assertDatabaseCount('students', 0);

        $application = ServiceApplication::where('service_applicant_id', $applicant->id)->firstOrFail();
        $this->assertSame('drivers_license', $application->category);
        $this->assertMatchesRegularExpression('/^CDS-LIC-\d{5}$/', $application->reference);
        $this->assertSame(50000.0, $application->amountPaid());
        $this->assertSame('paid', $application->paymentStatus());
        $this->assertSame('payment_confirmed', $application->status);

        $response->assertRedirect(route('service-applicants.show', $applicant));
    }

    public function test_registering_an_existing_student_charges_and_pays_in_one_step(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['name' => "Learner's Permit", 'price' => 6000]);
        $student = Student::factory()->create(['name' => 'Daniel Trainee']);
        $student->courses()->attach(Course::factory()->create()->id, ['enrolled_at' => now(), 'status' => 'active']);

        $response = $this->actingAs($user)->post('/learners-permit', [
            'mode' => 'existing',
            'student_id' => $student->id,
            'amount' => '6000',
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('students.show', $student));

        $studentService = StudentService::where('student_id', $student->id)->where('service_id', $service->id)->firstOrFail();
        $this->assertSame(6000.0, $studentService->amountPaid());
        $this->assertSame('paid', $studentService->status());
    }

    public function test_the_register_form_offers_a_choice_when_a_second_price_tier_exists_for_the_category(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Learner's Permit", 'price' => 6000]);
        Service::factory()->create(['name' => "Learner's Permit (Walk-In)", 'price' => 10000, 'category' => 'learners_permit']);

        $response = $this->actingAs($user)->get('/learners-permit');

        $response->assertOk();
        $response->assertSee('id="new_applicant_service_id"', false);
        $response->assertSee("Learner's Permit (₦6,000.00)");
        $response->assertSee("Learner's Permit (Walk-In) (₦10,000.00)");
    }

    public function test_the_register_form_has_no_rate_selector_with_only_one_price_tier(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Learner's Permit", 'price' => 6000]);

        $response = $this->actingAs($user)->get('/learners-permit');

        $response->assertOk();
        $response->assertDontSee('id="new_applicant_service_id"', false);
    }

    public function test_registering_an_applicant_with_the_picked_price_tier_charges_its_price(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Learner's Permit", 'price' => 6000]);
        $walkIn = Service::factory()->create(['name' => "Learner's Permit (Walk-In)", 'price' => 10000, 'category' => 'learners_permit']);

        $response = $this->actingAs($user)->post('/learners-permit', $this->newApplicantPayload([
            'service_id' => $walkIn->id,
            'amount' => '10000',
        ]));

        $response->assertSessionHasNoErrors();

        $applicant = ServiceApplicant::where('phone', '08011112222')->firstOrFail();
        $application = ServiceApplication::where('service_applicant_id', $applicant->id)->firstOrFail();
        $this->assertSame(10000.0, (float) $application->amount);
        $this->assertSame('paid', $application->paymentStatus());
    }

    public function test_a_price_tier_from_a_different_category_is_ignored(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Learner's Permit", 'price' => 6000]);
        $otherCategoryService = Service::factory()->create(['name' => 'Online Certificate', 'price' => 20000]);

        $response = $this->actingAs($user)->post('/learners-permit', $this->newApplicantPayload([
            'service_id' => $otherCategoryService->id,
            'amount' => '6000',
        ]));

        $response->assertSessionHasNoErrors();

        $application = ServiceApplication::where('category', 'learners_permit')->firstOrFail();
        $this->assertSame(6000.0, (float) $application->amount);
    }

    public function test_registering_an_existing_student_via_the_register_form_snapshots_the_pass_through_cost(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['name' => "Driver's License Processing", 'price' => 50000, 'external_cost' => 21450]);
        $student = Student::factory()->create();
        $student->courses()->attach(Course::factory()->create()->id, ['enrolled_at' => now(), 'status' => 'active']);

        $this->actingAs($user)->post('/driver-license', [
            'mode' => 'existing',
            'student_id' => $student->id,
            'amount' => '50000',
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
        ])->assertSessionHasNoErrors();

        $studentService = StudentService::where('student_id', $student->id)->where('service_id', $service->id)->firstOrFail();
        $this->assertSame(21450.0, (float) $studentService->external_cost);
    }

    public function test_registering_an_existing_applicant_for_another_service_reuses_their_profile(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Driver's License Processing", 'price' => 50000]);
        $applicant = ServiceApplicant::factory()->create(['name' => 'Previously Registered']);

        $response = $this->actingAs($user)->post('/driver-license', [
            'mode' => 'existing_applicant',
            'service_applicant_id' => $applicant->id,
            'amount' => '50000',
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseCount('service_applicants', 1);
        $response->assertRedirect(route('service-applicants.show', $applicant));

        $application = ServiceApplication::where('service_applicant_id', $applicant->id)->firstOrFail();
        $this->assertSame('drivers_license', $application->category);
        $this->assertSame(50000.0, $application->amountPaid());
    }

    public function test_a_part_payment_leaves_the_application_partially_paid(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Driver's License Processing", 'price' => 50000]);

        $response = $this->actingAs($user)->post('/driver-license', $this->newApplicantPayload(['amount' => '20000']));

        $response->assertSessionHasNoErrors();

        $application = ServiceApplication::where('category', 'drivers_license')->firstOrFail();
        $this->assertSame(50000.0, (float) $application->amount);
        $this->assertSame(20000.0, $application->amountPaid());
        $this->assertSame('part_payment', $application->paymentStatus());
        $this->assertSame('new_application', $application->status);
    }

    public function test_paying_for_an_applicants_open_application_adds_to_it_instead_of_duplicating(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Driver's License Processing", 'price' => 50000]);
        $applicant = ServiceApplicant::factory()->create();
        $application = ServiceApplication::factory()->create([
            'service_applicant_id' => $applicant->id,
            'category' => 'drivers_license',
            'amount' => 50000,
            'status' => 'new_application',
        ]);
        $application->payments()->create(['amount' => 20000, 'payment_method' => 'cash', 'paid_at' => now()->toDateString()]);

        $response = $this->actingAs($user)->post('/driver-license', [
            'mode' => 'existing_applicant',
            'service_applicant_id' => $applicant->id,
            'amount' => '30000',
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseCount('service_applications', 1);

        $application->refresh();
        $this->assertSame(50000.0, $application->amountPaid());
        $this->assertSame('paid', $application->paymentStatus());
        $this->assertSame('payment_confirmed', $application->status);
    }

    public function test_paying_for_an_existing_students_open_charge_adds_to_it_instead_of_duplicating(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['name' => "Driver's License Processing", 'price' => 50000]);
        $student = Student::factory()->create();
        $existingCharge = $this->chargeFor($student, $service);
        Payment::factory()->create(['student_id' => $student->id, 'status' => 'paid'])
            ->allocations()->create(['allocation_type' => 'service', 'student_service_id' => $existingCharge->id, 'amount' => 20000]);

        $response = $this->actingAs($user)->post('/driver-license', [
            'mode' => 'existing',
            'student_id' => $student->id,
            'amount' => '30000',
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseCount('student_services', 1);

        $existingCharge->refresh();
        $this->assertSame(50000.0, $existingCharge->amountPaid());
        $this->assertSame('paid', $existingCharge->status());
    }

    public function test_registering_a_new_applicant_requires_the_core_fields(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Learner's Permit"]);

        $response = $this->actingAs($user)->post('/learners-permit', ['mode' => 'new_applicant']);

        $response->assertSessionHasErrors(['name', 'phone', 'amount', 'payment_method', 'payment_date']);
        $this->assertDatabaseCount('service_applicants', 0);
    }

    public function test_registering_a_new_applicant_with_a_phone_already_on_file_is_rejected(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Learner's Permit"]);
        ServiceApplicant::factory()->create(['phone' => '08011112222', 'name' => 'Already Registered']);

        $response = $this->actingAs($user)->post('/learners-permit', $this->newApplicantPayload());

        $response->assertSessionHasErrors('phone');
        $this->assertDatabaseCount('service_applicants', 1);
    }

    public function test_selecting_an_existing_student_requires_a_valid_student_id(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Driver's License Processing"]);

        $response = $this->actingAs($user)->post('/driver-license', [
            'mode' => 'existing',
            'amount' => '50000',
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
        ]);

        $response->assertSessionHasErrors('student_id');
    }

    public function test_selecting_an_existing_applicant_requires_a_valid_applicant_id(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Driver's License Processing"]);

        $response = $this->actingAs($user)->post('/driver-license', [
            'mode' => 'existing_applicant',
            'amount' => '50000',
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
        ]);

        $response->assertSessionHasErrors('service_applicant_id');
    }

    public function test_the_applicants_page_separates_service_applicants_from_existing_students(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['name' => "Driver's License Processing"]);

        ServiceApplication::factory()->create([
            'category' => 'drivers_license',
            'service_applicant_id' => ServiceApplicant::factory()->create(['name' => 'Amaka Applicant'])->id,
        ]);

        $existingStudent = Student::factory()->create(['name' => 'Daniel Trainee']);
        $existingStudent->courses()->attach(Course::factory()->create()->id, ['enrolled_at' => now(), 'status' => 'active']);
        $this->chargeFor($existingStudent, $service);

        $response = $this->actingAs($user)->get('/driver-license/applicants');

        $response->assertOk();
        $response->assertSee("Driver's License");
        $response->assertSee('Amaka Applicant');
        $response->assertSee('Daniel Trainee');
        $response->assertViewHas('stats', fn (array $stats) => $stats['total'] === 2
            && $stats['new_applicant'] === 1
            && $stats['existing_student'] === 1);
    }

    public function test_a_secretary_does_not_see_the_price_column_on_the_applicants_page(): void
    {
        $secretary = User::factory()->secretary()->create();
        $service = Service::factory()->create(['name' => "Driver's License Processing", 'price' => 8888]);
        $this->chargeFor(Student::factory()->create(['name' => 'Amaka Walk-in']), $service, ['price' => 8888]);

        $response = $this->actingAs($secretary)->get('/driver-license/applicants');

        $response->assertOk();
        $response->assertDontSee('8,888.00');
    }

    public function test_a_director_sees_the_price_column_on_the_applicants_page(): void
    {
        $director = User::factory()->director()->create();
        $service = Service::factory()->create(['name' => "Driver's License Processing", 'price' => 8888]);
        $this->chargeFor(Student::factory()->create(['name' => 'Amaka Walk-in']), $service, ['price' => 8888]);

        $response = $this->actingAs($director)->get('/driver-license/applicants');

        $response->assertOk();
        $response->assertSee('8,888.00');
    }

    public function test_a_service_with_no_charges_yet_shows_an_empty_applicants_page(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Learner's Permit"]);

        $response = $this->actingAs($user)->get('/learners-permit/applicants');

        $response->assertOk();
        $response->assertSee('No applicants yet.');
        $response->assertViewHas('stats', fn (array $stats) => $stats['total'] === 0);
    }

    public function test_the_applicants_page_filters_by_source(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['name' => "Driver's License Processing"]);

        $walkIn = Student::factory()->create(['name' => 'Amaka Walk-in']);
        $this->chargeFor($walkIn, $service);

        $existingStudent = Student::factory()->create(['name' => 'Daniel Trainee']);
        $existingStudent->courses()->attach(Course::factory()->create()->id, ['enrolled_at' => now(), 'status' => 'active']);
        $this->chargeFor($existingStudent, $service);

        $response = $this->actingAs($user)->get('/driver-license/applicants?source=walk_in');

        $response->assertOk();
        $response->assertSee('Amaka Walk-in');
        $response->assertDontSee('Daniel Trainee');
    }

    public function test_the_applicants_page_filters_by_application_status(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Driver's License Processing"]);

        ServiceApplication::factory()->create([
            'category' => 'drivers_license',
            'service_applicant_id' => ServiceApplicant::factory()->create(['name' => 'Pending Applicant'])->id,
            'status' => 'new_application',
        ]);
        ServiceApplication::factory()->create([
            'category' => 'drivers_license',
            'service_applicant_id' => ServiceApplicant::factory()->create(['name' => 'Finished Applicant'])->id,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($user)->get('/driver-license/applicants?status=completed');

        $response->assertOk();
        $response->assertSee('Finished Applicant');
        $response->assertDontSee('Pending Applicant');
    }

    public function test_the_applicants_page_filters_by_the_completed_tile_drilldown(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Driver's License Processing"]);

        ServiceApplication::factory()->create([
            'category' => 'drivers_license',
            'service_applicant_id' => ServiceApplicant::factory()->create(['name' => 'Pending Applicant'])->id,
            'status' => 'processing',
        ]);
        ServiceApplication::factory()->create([
            'category' => 'drivers_license',
            'service_applicant_id' => ServiceApplicant::factory()->create(['name' => 'Finished Applicant'])->id,
            'status' => 'collected',
        ]);

        $completed = $this->actingAs($user)->get('/driver-license/applicants?completed=1');
        $completed->assertOk();
        $completed->assertSee('Finished Applicant');
        $completed->assertDontSee('Pending Applicant');

        $pending = $this->actingAs($user)->get('/driver-license/applicants?completed=0');
        $pending->assertOk();
        $pending->assertSee('Pending Applicant');
        $pending->assertDontSee('Finished Applicant');
    }

    public function test_the_applicants_page_filters_by_the_outstanding_tile_drilldown(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Driver's License Processing"]);

        $paidApplication = ServiceApplication::factory()->create([
            'category' => 'drivers_license',
            'service_applicant_id' => ServiceApplicant::factory()->create(['name' => 'Paid In Full'])->id,
            'amount' => 50000,
        ]);
        $paidApplication->payments()->create(['amount' => 50000, 'payment_method' => 'cash', 'paid_at' => now()->toDateString()]);

        ServiceApplication::factory()->create([
            'category' => 'drivers_license',
            'service_applicant_id' => ServiceApplicant::factory()->create(['name' => 'Still Owing'])->id,
            'amount' => 50000,
        ]);

        $response = $this->actingAs($user)->get('/driver-license/applicants?outstanding=1');

        $response->assertOk();
        $response->assertSee('Still Owing');
        $response->assertDontSee('Paid In Full');
    }

    public function test_the_applicants_page_filters_by_payment_status(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['name' => "Driver's License Processing", 'price' => 10000]);

        $paidApplicant = Student::factory()->create(['name' => 'Paid Applicant']);
        $paidCharge = $this->chargeFor($paidApplicant, $service);
        $payment = Payment::factory()->create(['student_id' => $paidApplicant->id, 'status' => 'paid', 'amount' => 10000]);
        PaymentAllocation::factory()->create([
            'payment_id' => $payment->id,
            'allocation_type' => 'service',
            'student_service_id' => $paidCharge->id,
            'amount' => 10000,
        ]);

        $unpaidApplicant = Student::factory()->create(['name' => 'Unpaid Applicant']);
        $this->chargeFor($unpaidApplicant, $service);

        $response = $this->actingAs($user)->get('/driver-license/applicants?status=paid');

        $response->assertOk();
        $response->assertSee('Paid Applicant');
        $response->assertDontSee('Unpaid Applicant');
    }

    public function test_the_week_filter_includes_a_charge_made_on_the_first_day_of_the_week(): void
    {
        // Regression test: a naive date-range comparison against an
        // uncast Carbon lower bound stringifies as "Y-m-d 00:00:00", which
        // would sort *after* a charge actually created on the Monday the
        // week starts - the same bug already fixed once in
        // DashboardController, guarded against here via a between() check
        // on the real Carbon instance instead of a string comparison.
        $this->travelTo(Carbon::parse('next Monday')->setTime(10, 0));

        $user = User::factory()->create();
        $service = Service::factory()->create(['name' => "Driver's License Processing"]);
        $student = Student::factory()->create(['name' => 'Monday Applicant']);
        $this->chargeFor($student, $service);

        $response = $this->actingAs($user)->get('/driver-license/applicants?period=week');

        $response->assertOk();
        $response->assertSee('Monday Applicant');
    }

    public function test_a_specific_date_filters_to_only_that_days_applicants(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['name' => "Driver's License Processing"]);

        $this->travelTo(Carbon::parse('2026-01-01')->setTime(10, 0));
        $oldApplicant = Student::factory()->create(['name' => 'New Year Applicant']);
        $this->chargeFor($oldApplicant, $service);

        $this->travelTo(Carbon::parse('2026-01-05')->setTime(10, 0));
        $recentApplicant = Student::factory()->create(['name' => 'Later Applicant']);
        $this->chargeFor($recentApplicant, $service);

        $response = $this->actingAs($user)->get('/driver-license/applicants?date=2026-01-01');

        $response->assertOk();
        $response->assertSee('New Year Applicant');
        $response->assertDontSee('Later Applicant');
    }

    public function test_a_specific_date_takes_priority_over_the_period_filter(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['name' => "Driver's License Processing"]);

        $this->travelTo(Carbon::parse('2026-01-01')->setTime(10, 0));
        $oldApplicant = Student::factory()->create(['name' => 'New Year Applicant']);
        $this->chargeFor($oldApplicant, $service);

        $this->travelTo(Carbon::parse('2026-01-05')->setTime(10, 0));

        $response = $this->actingAs($user)->get('/driver-license/applicants?period=today&date=2026-01-01');

        $response->assertOk();
        $response->assertSee('New Year Applicant');
    }

    public function test_guests_are_redirected_to_login_from_the_certificate_sections(): void
    {
        $this->get('/online-certificate')->assertRedirect('/login');
        $this->get('/online-certificate/applicants')->assertRedirect('/login');
    }

    public function test_registering_a_new_applicant_for_an_online_certificate_charges_and_pays_in_one_step(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => 'Online Certificate', 'price' => 20000]);

        $response = $this->actingAs($user)->post('/online-certificate', $this->newApplicantPayload(['amount' => '20000']));

        $response->assertSessionHasNoErrors();
        $applicant = ServiceApplicant::where('phone', '08011112222')->firstOrFail();

        $application = ServiceApplication::where('service_applicant_id', $applicant->id)->firstOrFail();
        $this->assertSame('online_certificate', $application->category);
        $this->assertSame(20000.0, $application->amountPaid());
        $this->assertSame('paid', $application->paymentStatus());
    }

    public function test_the_online_certificate_applicants_page_lists_charges_made_for_it(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['name' => 'Online Certificate']);
        $applicant = Student::factory()->create(['name' => 'Certificate Applicant']);
        $this->chargeFor($applicant, $service);

        $response = $this->actingAs($user)->get('/online-certificate/applicants');

        $response->assertOk();
        $response->assertSee('Certificate Applicant');
    }

    public function test_the_online_certificate_form_shows_a_friendly_message_when_the_catalog_service_is_missing(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/online-certificate');

        $response->assertOk();
        $response->assertSee("isn't set up yet");
        $response->assertSee('Online Certificate');
    }

    public function test_guests_are_redirected_to_login_from_the_school_certificate_section(): void
    {
        $this->get('/school-certificate')->assertRedirect('/login');
        $this->get('/school-certificate/applicants')->assertRedirect('/login');
    }

    public function test_registering_a_new_applicant_for_a_school_certificate_charges_and_pays_in_one_step(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => 'School Certificate', 'price' => 5000]);

        $response = $this->actingAs($user)->post('/school-certificate', $this->newApplicantPayload(['amount' => '5000']));

        $response->assertSessionHasNoErrors();
        $applicant = ServiceApplicant::where('phone', '08011112222')->firstOrFail();

        $application = ServiceApplication::where('service_applicant_id', $applicant->id)->firstOrFail();
        $this->assertSame('school_certificate', $application->category);
        $this->assertSame(5000.0, $application->amountPaid());
        $this->assertSame('paid', $application->paymentStatus());
    }

    public function test_the_school_certificate_applicants_page_lists_charges_made_for_it(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['name' => 'School Certificate']);
        $applicant = Student::factory()->create(['name' => 'School Certificate Applicant']);
        $this->chargeFor($applicant, $service);

        $response = $this->actingAs($user)->get('/school-certificate/applicants');

        $response->assertOk();
        $response->assertSee('School Certificate Applicant');
    }

    public function test_the_school_certificate_form_shows_a_friendly_message_when_the_catalog_service_is_missing(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/school-certificate');

        $response->assertOk();
        $response->assertSee("isn't set up yet");
        $response->assertSee('School Certificate');
    }

    public function test_the_form_page_shows_a_friendly_message_when_the_catalog_service_is_missing(): void
    {
        // Regression test: production only runs migrations on deploy, not
        // ServicePriceListSeeder - a missing or renamed catalog row must
        // never surface as a raw, unexplained 404 (firstOrFail()'s default).
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/driver-license');

        $response->assertOk();
        $response->assertSee("isn't set up yet");
        $response->assertSee("Driver's License Processing");
    }

    public function test_the_applicants_page_shows_a_friendly_message_when_the_catalog_service_is_missing(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/learners-permit/applicants');

        $response->assertOk();
        $response->assertSee("isn't set up yet");
    }

    public function test_a_director_sees_a_link_to_add_the_missing_catalog_service(): void
    {
        $director = User::factory()->director()->create();

        $response = $this->actingAs($director)->get('/driver-license');

        $response->assertOk();
        $response->assertSee(route('services.create'), false);
    }

    public function test_the_add_link_pre_fills_the_exact_name_and_suggested_price(): void
    {
        $director = User::factory()->director()->create();

        $response = $this->actingAs($director)->get('/driver-license');

        $response->assertOk();
        $response->assertSee(route('services.create', [
            'name' => "Driver's License Processing",
            'price' => 50000,
            'processing_days' => 30,
        ]));
    }

    public function test_a_non_director_is_told_to_ask_a_director_instead_of_a_add_link(): void
    {
        $secretary = User::factory()->secretary()->create();

        $response = $this->actingAs($secretary)->get('/driver-license');

        $response->assertOk();
        $response->assertSee('Ask a director to add it');
        $response->assertDontSee(route('services.create'), false);
    }

    public function test_registering_a_new_applicant_fails_gracefully_when_the_catalog_service_is_missing(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/driver-license', $this->newApplicantPayload(['email' => 'no.catalog@example.com']));

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('service_applicants', 0);
    }
}
