<?php

namespace Tests\Feature;

use App\Http\Controllers\ServiceApplicationController;
use App\Models\Service;
use App\Models\ServiceApplicant;
use App\Models\ServiceApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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

    public function test_a_rejected_application_is_excluded_from_the_pending_total(): void
    {
        $user = User::factory()->create();

        $applicant = ServiceApplicant::factory()->create();
        ServiceApplication::factory()->create(['service_applicant_id' => $applicant->id, 'category' => 'drivers_license', 'status' => 'rejected']);
        ServiceApplication::factory()->create(['service_applicant_id' => ServiceApplicant::factory()->create()->id, 'category' => 'learners_permit', 'status' => 'processing']);

        $response = $this->actingAs($user)->get('/service-management');

        $response->assertOk();
        $response->assertViewHas('overall', fn (array $overall) => $overall['total'] === 2
            && $overall['completed'] === 0
            && $overall['pending'] === 1);
    }

    public function test_the_overall_totals_do_not_requery_every_category_a_second_time(): void
    {
        $user = User::factory()->create();

        DB::enableQueryLog();
        $this->actingAs($user)->get('/service-management');
        $queryLog = DB::getQueryLog();
        DB::disableQueryLog();

        $categoryQueries = collect($queryLog)->filter(
            fn (array $query) => str_contains($query['query'], 'service_applications') && str_contains($query['query'], 'category')
        );

        // forCategory() runs one such query per category - if overall()
        // still recomputed every category instead of reusing $cards,
        // this would be double.
        $this->assertCount(count(ServiceApplicationController::SERVICE_NAMES), $categoryQueries);
    }

    public function test_the_driving_lessons_card_links_to_the_students_section(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/service-management');

        $response->assertOk();
        $response->assertSee(route('students.index'), false);
    }

    public function test_the_period_filter_scopes_the_totals_to_that_window(): void
    {
        $user = User::factory()->create();

        $applicant = ServiceApplicant::factory()->create();
        ServiceApplication::factory()->create(['service_applicant_id' => $applicant->id, 'category' => 'drivers_license', 'created_at' => now()]);
        ServiceApplication::factory()->create(['service_applicant_id' => ServiceApplicant::factory()->create()->id, 'category' => 'learners_permit', 'created_at' => now()->subYear()]);

        $response = $this->actingAs($user)->get('/service-management?period=year');

        $response->assertOk();
        $response->assertViewHas('period', 'year');
        $response->assertViewHas('overall', fn (array $overall) => $overall['total'] === 1);

        $allTime = $this->actingAs($user)->get('/service-management');
        $allTime->assertViewHas('overall', fn (array $overall) => $overall['total'] === 2);
    }

    public function test_an_unknown_period_falls_back_to_all_time(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/service-management?period=not_a_real_period');

        $response->assertOk();
        $response->assertViewHas('period', 'all_time');
    }
}
