<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServiceApplicant;
use App\Models\ServiceApplication;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The drilldown behind the Service Management dashboard's "Total
 * Applications"/"Completed"/"Pending"/"Total Service Revenue"/"Total
 * Outstanding" tiles - every application row across every category, not
 * scoped to one the way the per-category applicants() page is. Rendered by
 * ServiceManagementDashboardController::applications().
 */
class ServiceManagementApplicationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/service-management/applications')->assertRedirect('/login');
    }

    public function test_it_lists_applications_across_every_category(): void
    {
        $user = User::factory()->create();

        ServiceApplication::factory()->create([
            'category' => 'drivers_license',
            'service_applicant_id' => ServiceApplicant::factory()->create(['name' => 'Licence Applicant'])->id,
        ]);
        ServiceApplication::factory()->create([
            'category' => 'learners_permit',
            'service_applicant_id' => ServiceApplicant::factory()->create(['name' => 'Permit Applicant'])->id,
        ]);

        $response = $this->actingAs($user)->get('/service-management/applications');

        $response->assertOk();
        $response->assertSee('Licence Applicant');
        $response->assertSee('Permit Applicant');
    }

    public function test_it_filters_by_category(): void
    {
        $user = User::factory()->create();

        ServiceApplication::factory()->create([
            'category' => 'drivers_license',
            'service_applicant_id' => ServiceApplicant::factory()->create(['name' => 'Licence Applicant'])->id,
        ]);
        ServiceApplication::factory()->create([
            'category' => 'learners_permit',
            'service_applicant_id' => ServiceApplicant::factory()->create(['name' => 'Permit Applicant'])->id,
        ]);

        $response = $this->actingAs($user)->get('/service-management/applications?category=drivers_license');

        $response->assertOk();
        $response->assertSee('Licence Applicant');
        $response->assertDontSee('Permit Applicant');
    }

    public function test_it_filters_by_the_completed_tile_drilldown(): void
    {
        $user = User::factory()->create();

        ServiceApplication::factory()->create([
            'category' => 'drivers_license',
            'service_applicant_id' => ServiceApplicant::factory()->create(['name' => 'Pending Applicant'])->id,
            'status' => 'processing',
        ]);
        ServiceApplication::factory()->create([
            'category' => 'learners_permit',
            'service_applicant_id' => ServiceApplicant::factory()->create(['name' => 'Finished Applicant'])->id,
            'status' => 'completed',
        ]);

        $completed = $this->actingAs($user)->get('/service-management/applications?completed=1');
        $completed->assertOk();
        $completed->assertSee('Finished Applicant');
        $completed->assertDontSee('Pending Applicant');

        $pending = $this->actingAs($user)->get('/service-management/applications?completed=0');
        $pending->assertOk();
        $pending->assertSee('Pending Applicant');
        $pending->assertDontSee('Finished Applicant');
    }

    public function test_a_rejected_application_is_excluded_from_both_the_completed_and_pending_drilldowns(): void
    {
        $user = User::factory()->create();

        ServiceApplication::factory()->create([
            'category' => 'drivers_license',
            'service_applicant_id' => ServiceApplicant::factory()->create(['name' => 'Rejected Applicant'])->id,
            'status' => 'rejected',
        ]);
        ServiceApplication::factory()->create([
            'category' => 'learners_permit',
            'service_applicant_id' => ServiceApplicant::factory()->create(['name' => 'Pending Applicant'])->id,
            'status' => 'processing',
        ]);

        $pending = $this->actingAs($user)->get('/service-management/applications?completed=0');
        $pending->assertOk();
        $pending->assertSee('Pending Applicant');
        $pending->assertDontSee('Rejected Applicant');

        $completed = $this->actingAs($user)->get('/service-management/applications?completed=1');
        $completed->assertOk();
        $completed->assertDontSee('Rejected Applicant');
    }

    public function test_it_filters_by_the_outstanding_tile_drilldown(): void
    {
        $user = User::factory()->create();

        $paidApplication = ServiceApplication::factory()->create([
            'category' => 'drivers_license',
            'service_applicant_id' => ServiceApplicant::factory()->create(['name' => 'Paid In Full'])->id,
            'amount' => 50000,
        ]);
        $paidApplication->payments()->create(['amount' => 50000, 'payment_method' => 'cash', 'paid_at' => now()->toDateString()]);

        ServiceApplication::factory()->create([
            'category' => 'learners_permit',
            'service_applicant_id' => ServiceApplicant::factory()->create(['name' => 'Still Owing'])->id,
            'amount' => 6000,
        ]);

        $response = $this->actingAs($user)->get('/service-management/applications?outstanding=1');

        $response->assertOk();
        $response->assertSee('Still Owing');
        $response->assertDontSee('Paid In Full');
    }

    public function test_it_includes_existing_student_charges_alongside_service_applicant_rows(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['name' => "Driver's License Processing"]);
        $student = Student::factory()->create(['name' => 'Existing Student Buyer']);
        $student->studentServices()->create(['service_id' => $service->id, 'price' => $service->price]);

        $response = $this->actingAs($user)->get('/service-management/applications');

        $response->assertOk();
        $response->assertSee('Existing Student Buyer');
    }

    public function test_a_secretary_does_not_see_the_price_column(): void
    {
        $secretary = User::factory()->secretary()->create();
        ServiceApplication::factory()->create([
            'category' => 'drivers_license',
            'service_applicant_id' => ServiceApplicant::factory()->create()->id,
        ]);

        $response = $this->actingAs($secretary)->get('/service-management/applications');

        $response->assertOk();
        $response->assertDontSee('Price');
    }
}
