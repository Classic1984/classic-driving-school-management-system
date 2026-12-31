<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\Certificate;
use App\Models\CertificateFeedback;
use App\Models\Course;
use App\Models\Instructor;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CertificateTest extends TestCase
{
    use RefreshDatabase;

    protected function enrollAndComplete(Student $student, Course $course): void
    {
        $course->students()->attach($student->id, [
            'enrolled_at' => now()->toDateString(),
            'due_date' => now()->addDays($course->gracePeriodDays())->toDateString(),
            'status' => 'completed',
        ]);
        Assessment::factory()->create(['student_id' => $student->id, 'course_id' => $course->id, 'result' => 'pass']);
    }

    public function test_guests_are_redirected_to_login_from_certificate_routes(): void
    {
        $certificate = Certificate::factory()->create();

        $this->get('/certificates')->assertRedirect('/login');
        $this->get('/certificates/create')->assertRedirect('/login');
        $this->get("/certificates/{$certificate->id}")->assertRedirect('/login');
        $this->get("/certificates/{$certificate->id}/edit")->assertRedirect('/login');
        $this->post('/certificates', [])->assertRedirect('/login');
        $this->put("/certificates/{$certificate->id}", [])->assertRedirect('/login');
        $this->delete("/certificates/{$certificate->id}")->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_certificate_index(): void
    {
        $user = User::factory()->create();
        $certificate = Certificate::factory()->create();

        $response = $this->actingAs($user)->get('/certificates');

        $response->assertOk();
        $response->assertSee($certificate->certificate_number);
    }

    public function test_the_index_page_shows_overview_stats_for_total_this_month_students_and_courses(): void
    {
        $user = User::factory()->create();
        $courseOne = Course::factory()->create();
        $courseTwo = Course::factory()->create();
        $studentOne = Student::factory()->create();
        $studentTwo = Student::factory()->create();

        Certificate::factory()->create(['student_id' => $studentOne->id, 'course_id' => $courseOne->id, 'issue_date' => now()]);
        Certificate::factory()->create(['student_id' => $studentTwo->id, 'course_id' => $courseOne->id, 'issue_date' => now()]);
        Certificate::factory()->create(['student_id' => $studentOne->id, 'course_id' => $courseTwo->id, 'issue_date' => now()->subYear()]);

        $response = $this->actingAs($user)->get('/certificates');

        $response->assertOk();
        $response->assertSeeTextInOrder(['3', 'Total Certificates']);
        $response->assertSeeTextInOrder(['2', 'This Month']);
        $response->assertSeeTextInOrder(['2', 'Students Certified']);
        $response->assertSeeTextInOrder(['2', 'Courses Covered']);
    }

    public function test_authenticated_user_can_view_create_form(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/certificates/create');

        $response->assertOk();
    }

    public function test_certificate_can_be_issued_for_a_completed_enrollment(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create();
        $instructor = Instructor::factory()->create();
        $this->enrollAndComplete($student, $course);

        $response = $this->actingAs($user)->post('/certificates', [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'instructor_id' => $instructor->id,
            'issue_date' => now()->toDateString(),
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect('/certificates');

        $certificate = Certificate::where('student_id', $student->id)->where('course_id', $course->id)->firstOrFail();
        $this->assertMatchesRegularExpression('/^CDS-CERT-\d{4}-\d{5}$/', $certificate->certificate_number);
    }

    public function test_certificate_numbers_are_derived_from_the_row_id_and_issue_year(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create();
        $this->enrollAndComplete($student, $course);

        $this->actingAs($user)->post('/certificates', [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'issue_date' => '2026-08-10',
        ])->assertSessionHasNoErrors();

        $certificate = Certificate::where('student_id', $student->id)->where('course_id', $course->id)->firstOrFail();
        $this->assertSame('CDS-CERT-2026-'.str_pad((string) $certificate->id, 5, '0', STR_PAD_LEFT), $certificate->certificate_number);
    }

    public function test_certificate_cannot_be_issued_when_course_is_not_completed(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create();
        $course->students()->attach($student->id, [
            'enrolled_at' => now()->toDateString(),
            'due_date' => now()->addDays($course->gracePeriodDays())->toDateString(),
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->post('/certificates', [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'issue_date' => now()->toDateString(),
        ]);

        $response->assertSessionHasErrors('student_id');
        $this->assertDatabaseCount('certificates', 0);
    }

    public function test_certificate_cannot_be_issued_for_a_student_not_enrolled_in_the_course(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create();

        $response = $this->actingAs($user)->post('/certificates', [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'issue_date' => now()->toDateString(),
        ]);

        $response->assertSessionHasErrors('student_id');
        $this->assertDatabaseCount('certificates', 0);
    }

    public function test_only_one_certificate_per_student_and_course_is_allowed(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create();
        $this->enrollAndComplete($student, $course);

        Certificate::factory()->create(['student_id' => $student->id, 'course_id' => $course->id]);

        $response = $this->actingAs($user)->post('/certificates', [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'issue_date' => now()->toDateString(),
        ]);

        $response->assertSessionHasErrors('student_id');
        $this->assertDatabaseCount('certificates', 1);
    }

    public function test_authenticated_user_can_view_a_certificate(): void
    {
        $user = User::factory()->create();
        $certificate = Certificate::factory()->create();

        $response = $this->actingAs($user)->get("/certificates/{$certificate->id}");

        $response->assertOk();
        $response->assertSee($certificate->student->name);
        $response->assertSee($certificate->student->student_id_number);
        $response->assertSee($certificate->course->name);
        $response->assertSee($certificate->certificate_number);
    }

    public function test_admin_and_secretary_cannot_delete_a_certificate_but_director_can(): void
    {
        $admin = User::factory()->admin()->create();
        $secretary = User::factory()->secretary()->create();
        $director = User::factory()->director()->create();
        $certificate = Certificate::factory()->create();

        $this->actingAs($admin)->delete("/certificates/{$certificate->id}")->assertForbidden();
        $this->assertDatabaseHas('certificates', ['id' => $certificate->id]);

        $this->actingAs($secretary)->delete("/certificates/{$certificate->id}")->assertForbidden();
        $this->assertDatabaseHas('certificates', ['id' => $certificate->id]);

        $this->actingAs($director)->delete("/certificates/{$certificate->id}")->assertRedirect('/certificates');
        $this->assertDatabaseMissing('certificates', ['id' => $certificate->id]);
    }

    public function test_a_user_can_send_the_certificate_via_whatsapp(): void
    {
        Storage::fake('public');
        config([
            'services.twilio.account_sid' => 'AC-fake-sid',
            'services.twilio.auth_token' => 'fake-token',
            'services.twilio.whatsapp_from' => '+15550001111',
        ]);
        Http::fake(['api.twilio.com/*' => Http::response(['sid' => 'SM123'], 201)]);
        $user = User::factory()->create();
        $student = Student::factory()->create(['phone' => '08031234567']);
        $certificate = Certificate::factory()->create(['student_id' => $student->id]);

        $response = $this->actingAs($user)->post("/certificates/{$certificate->id}/whatsapp");

        $response->assertRedirect(route('certificates.show', $certificate));
        $this->assertSame('certificate-whatsapp-sent', session('status'));
        Http::assertSent(fn ($request) => $request['To'] === 'whatsapp:+2348031234567');
    }

    public function test_sending_the_certificate_via_whatsapp_fails_gracefully_when_twilio_is_not_configured(): void
    {
        Storage::fake('public');
        Http::fake();
        $user = User::factory()->create();
        $certificate = Certificate::factory()->create();

        $response = $this->actingAs($user)->post("/certificates/{$certificate->id}/whatsapp");

        $response->assertRedirect(route('certificates.show', $certificate));
        $this->assertSame('certificate-whatsapp-not-configured', session('status'));
        Http::assertNothingSent();
    }

    public function test_sending_the_certificate_via_whatsapp_fails_gracefully_when_the_student_has_no_phone(): void
    {
        Storage::fake('public');
        config([
            'services.twilio.account_sid' => 'AC-fake-sid',
            'services.twilio.auth_token' => 'fake-token',
            'services.twilio.whatsapp_from' => '+15550001111',
        ]);
        Http::fake();
        $user = User::factory()->create();
        $student = Student::factory()->create(['phone' => '']);
        $certificate = Certificate::factory()->create(['student_id' => $student->id]);

        $response = $this->actingAs($user)->post("/certificates/{$certificate->id}/whatsapp");

        $response->assertRedirect(route('certificates.show', $certificate));
        $this->assertSame('certificate-whatsapp-no-phone', session('status'));
        Http::assertNothingSent();
    }

    public function test_a_user_can_open_a_whatsapp_chat_link_for_the_certificate_without_twilio(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $student = Student::factory()->create(['phone' => '08031234567']);
        $certificate = Certificate::factory()->create(['student_id' => $student->id]);

        $response = $this->actingAs($user)->post("/certificates/{$certificate->id}/whatsapp-link");

        $response->assertRedirect();
        $this->assertStringStartsWith('https://wa.me/2348031234567?text=', $response->headers->get('Location'));
    }

    public function test_the_whatsapp_chat_link_fails_gracefully_when_the_student_has_no_phone(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $student = Student::factory()->create(['phone' => '']);
        $certificate = Certificate::factory()->create(['student_id' => $student->id]);

        $response = $this->actingAs($user)->post("/certificates/{$certificate->id}/whatsapp-link");

        $response->assertRedirect(route('certificates.show', $certificate));
        $this->assertSame('certificate-whatsapp-no-phone', session('status'));
    }

    public function test_a_user_can_send_a_feedback_survey_link_for_the_certificate(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['phone' => '08031234567']);
        $certificate = Certificate::factory()->create(['student_id' => $student->id]);

        $response = $this->actingAs($user)->post("/certificates/{$certificate->id}/feedback-survey");

        $response->assertRedirect();
        $this->assertStringStartsWith('https://wa.me/2348031234567?text=', $response->headers->get('Location'));
        $this->assertDatabaseHas('certificate_feedbacks', ['certificate_id' => $certificate->id]);
    }

    public function test_sending_the_feedback_survey_link_fails_gracefully_when_the_student_has_no_phone(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['phone' => '']);
        $certificate = Certificate::factory()->create(['student_id' => $student->id]);

        $response = $this->actingAs($user)->post("/certificates/{$certificate->id}/feedback-survey");

        $response->assertRedirect(route('certificates.show', $certificate));
        $this->assertSame('certificate-feedback-no-phone', session('status'));
    }

    public function test_sending_the_feedback_survey_link_twice_reuses_the_same_token(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['phone' => '08031234567']);
        $certificate = Certificate::factory()->create(['student_id' => $student->id]);

        $this->actingAs($user)->post("/certificates/{$certificate->id}/feedback-survey");
        $this->actingAs($user)->post("/certificates/{$certificate->id}/feedback-survey");

        $this->assertSame(1, CertificateFeedback::where('certificate_id', $certificate->id)->count());
    }
}
