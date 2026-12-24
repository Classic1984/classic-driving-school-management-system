<?php

namespace Tests\Feature;

use App\Models\ServiceApplicant;
use App\Models\ServiceApplication;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * A Service Applicant's profile - Section 8 of the Service Applicants
 * proposal: one record showing every application they've ever opened,
 * across every category, with payment history - plus moving an
 * application through its processing stages (Section 9).
 */
class ServiceApplicantTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $applicant = ServiceApplicant::factory()->create();

        $this->get(route('service-applicants.show', $applicant))->assertRedirect('/login');
        $this->get(route('service-applicants.index'))->assertRedirect('/login');
    }

    public function test_the_index_page_lists_every_applicant_with_their_outstanding_balance(): void
    {
        $user = User::factory()->create();
        $applicant = ServiceApplicant::factory()->create(['name' => 'Chinedu Okafor', 'phone' => '08011112222']);
        $application = ServiceApplication::factory()->create(['service_applicant_id' => $applicant->id, 'amount' => 50000]);
        $application->payments()->create(['amount' => 20000, 'payment_method' => 'cash', 'paid_at' => now()->toDateString()]);

        $response = $this->actingAs($user)->get(route('service-applicants.index'));

        $response->assertOk();
        $response->assertSee('Chinedu Okafor');
        $response->assertSee('30,000.00');
    }

    public function test_the_index_page_searches_by_name_phone_or_email(): void
    {
        $user = User::factory()->create();
        ServiceApplicant::factory()->create(['name' => 'Ngozi Adeyemi', 'phone' => '08033334444']);
        ServiceApplicant::factory()->create(['name' => 'Tunde Bakare', 'phone' => '08055556666']);

        $response = $this->actingAs($user)->get(route('service-applicants.index', ['search' => 'Ngozi']));

        $response->assertOk();
        $response->assertSee('Ngozi Adeyemi');
        $response->assertDontSee('Tunde Bakare');
    }

    public function test_the_profile_page_shows_every_application_across_every_category(): void
    {
        $user = User::factory()->create();
        $applicant = ServiceApplicant::factory()->create(['name' => 'Multi Service Applicant']);
        ServiceApplication::factory()->create(['service_applicant_id' => $applicant->id, 'category' => 'learners_permit', 'amount' => 6000]);
        ServiceApplication::factory()->create(['service_applicant_id' => $applicant->id, 'category' => 'drivers_license', 'amount' => 50000]);

        $response = $this->actingAs($user)->get(route('service-applicants.show', $applicant));

        $response->assertOk();
        $response->assertSee('Multi Service Applicant');
        $response->assertSee("Learner's Permit");
        $response->assertSee("Driver's Licence");
    }

    public function test_the_profile_page_shows_the_linked_student_when_the_applicant_has_converted(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Now A Student']);
        $applicant = ServiceApplicant::factory()->create(['student_id' => $student->id]);

        $response = $this->actingAs($user)->get(route('service-applicants.show', $applicant));

        $response->assertOk();
        $response->assertSee('View Student Profile');
        $response->assertSee($student->student_id_number);
    }

    public function test_the_profile_page_shows_the_total_outstanding_balance_across_applications(): void
    {
        $user = User::factory()->create();
        $applicant = ServiceApplicant::factory()->create();
        $application = ServiceApplication::factory()->create(['service_applicant_id' => $applicant->id, 'amount' => 50000]);
        $application->payments()->create(['amount' => 20000, 'payment_method' => 'cash', 'paid_at' => now()->toDateString()]);

        $response = $this->actingAs($user)->get(route('service-applicants.show', $applicant));

        $response->assertOk();
        $response->assertSee('30,000.00');
    }

    public function test_a_status_can_be_moved_forward_in_its_workflow(): void
    {
        $user = User::factory()->create();
        $applicant = ServiceApplicant::factory()->create();
        $application = ServiceApplication::factory()->create([
            'service_applicant_id' => $applicant->id,
            'category' => 'drivers_license',
            'status' => 'payment_confirmed',
        ]);

        $response = $this->actingAs($user)->patch(
            route('service-applicants.applications.status.update', [$applicant, $application]),
            ['status' => 'processing']
        );

        $response->assertRedirect(route('service-applicants.show', $applicant));
        $application->refresh();
        $this->assertSame('processing', $application->status);
        $this->assertSame($user->id, $application->status_changed_by);
        $this->assertNotNull($application->status_changed_at);
    }

    public function test_moving_to_completed_records_a_completion_time(): void
    {
        $user = User::factory()->create();
        $applicant = ServiceApplicant::factory()->create();
        $application = ServiceApplication::factory()->create([
            'service_applicant_id' => $applicant->id,
            'category' => 'drivers_license',
            'status' => 'awaiting_approval',
        ]);

        $this->actingAs($user)->patch(
            route('service-applicants.applications.status.update', [$applicant, $application]),
            ['status' => 'completed']
        );

        $application->refresh();
        $this->assertSame('completed', $application->status);
        $this->assertNotNull($application->completed_at);
    }

    public function test_an_application_can_be_rejected_from_any_stage(): void
    {
        $user = User::factory()->create();
        $applicant = ServiceApplicant::factory()->create();
        $application = ServiceApplication::factory()->create([
            'service_applicant_id' => $applicant->id,
            'category' => 'drivers_license',
            'status' => 'new_application',
        ]);

        $this->actingAs($user)->patch(
            route('service-applicants.applications.status.update', [$applicant, $application]),
            ['status' => 'rejected']
        );

        $application->refresh();
        $this->assertSame('rejected', $application->status);
    }

    public function test_an_invalid_status_is_rejected(): void
    {
        $user = User::factory()->create();
        $applicant = ServiceApplicant::factory()->create();
        $application = ServiceApplication::factory()->create(['service_applicant_id' => $applicant->id, 'category' => 'drivers_license']);

        $response = $this->actingAs($user)->patch(
            route('service-applicants.applications.status.update', [$applicant, $application]),
            ['status' => 'not-a-real-status']
        );

        $response->assertSessionHasErrors('status');
    }

    public function test_an_application_belonging_to_a_different_applicant_cannot_be_updated_through_this_url(): void
    {
        $user = User::factory()->create();
        $applicant = ServiceApplicant::factory()->create();
        $otherApplicant = ServiceApplicant::factory()->create();
        $application = ServiceApplication::factory()->create(['service_applicant_id' => $otherApplicant->id, 'category' => 'drivers_license']);

        $response = $this->actingAs($user)->patch(
            route('service-applicants.applications.status.update', [$applicant, $application]),
            ['status' => 'processing']
        );

        $response->assertNotFound();
    }
}
