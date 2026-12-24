<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServiceApplicant;
use App\Models\ServiceApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Section 4 of the Service Applicants proposal: one overview across every
 * service CDSMS offers besides driving lessons.
 */
class ServiceManagementDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/service-management')->assertRedirect('/login');
    }

    public function test_the_dashboard_shows_a_card_for_every_category(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/service-management');

        $response->assertOk();
        $response->assertSee("Driver's Licence");
        $response->assertSee("Learner's Permit");
        $response->assertSee('Online Certificate');
        $response->assertSee('School Certificate');
        $response->assertSee('Driving Lessons');
        $response->assertSee(route('school-certificate.applicants'), false);
    }

    public function test_the_dashboard_totals_count_applicants_across_categories(): void
    {
        $user = User::factory()->create();
        Service::factory()->create(['name' => "Driver's License Processing", 'price' => 50000]);
        Service::factory()->create(['name' => "Learner's Permit", 'price' => 6000]);

        $applicant = ServiceApplicant::factory()->create();
        ServiceApplication::factory()->create(['service_applicant_id' => $applicant->id, 'category' => 'drivers_license', 'amount' => 50000]);
        ServiceApplication::factory()->create(['service_applicant_id' => ServiceApplicant::factory()->create()->id, 'category' => 'learners_permit', 'amount' => 6000]);

        $response = $this->actingAs($user)->get('/service-management');

        $response->assertOk();
        $response->assertViewHas('totalApplicants', 2);
        $response->assertViewHas('overall', fn (array $overall) => $overall['total'] === 2);
    }

    public function test_the_driving_lessons_card_links_to_the_students_section(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/service-management');

        $response->assertOk();
        $response->assertSee(route('students.index'), false);
    }
}
