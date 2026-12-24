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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The one-time backfill for walk-ins the old Driver's License/Permit/
 * Certificate flow saved as Student rows - see
 * MigrateWalkInServiceApplicants. It only ever adds rows; the original
 * Student/StudentService/Payment data must survive untouched.
 */
class MigrateWalkInServiceApplicantsTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_service_applicant_and_application_with_payment_history_preserved(): void
    {
        $service = Service::factory()->create(['name' => "Driver's License Processing", 'price' => 50000]);
        $student = Student::factory()->create(['name' => 'Old Walk-in', 'phone' => '08099998888']);
        $studentService = $student->studentServices()->create(['service_id' => $service->id, 'price' => 50000]);
        $payment = Payment::factory()->create(['student_id' => $student->id, 'status' => 'paid', 'payment_method' => 'cash', 'amount' => 30000]);
        PaymentAllocation::factory()->create([
            'payment_id' => $payment->id,
            'allocation_type' => 'service',
            'student_service_id' => $studentService->id,
            'amount' => 30000,
        ]);

        $this->artisan('app:migrate-walk-in-service-applicants')->assertExitCode(0);

        $applicant = ServiceApplicant::where('phone', '08099998888')->firstOrFail();
        $this->assertSame('Old Walk-in', $applicant->name);
        $this->assertNull($applicant->student_id);

        $application = ServiceApplication::where('service_applicant_id', $applicant->id)->firstOrFail();
        $this->assertSame('drivers_license', $application->category);
        $this->assertSame(50000.0, (float) $application->amount);
        $this->assertSame(30000.0, $application->amountPaid());
        $this->assertSame('payment_confirmed', $application->status);

        // The original rows must survive completely untouched.
        $this->assertDatabaseHas('students', ['id' => $student->id]);
        $this->assertDatabaseHas('student_services', ['id' => $studentService->id]);
        $this->assertDatabaseHas('payments', ['id' => $payment->id]);
    }

    public function test_an_existing_enrolled_student_is_never_migrated(): void
    {
        $service = Service::factory()->create(['name' => "Driver's License Processing", 'price' => 50000]);
        $student = Student::factory()->create(['phone' => '08011110000']);
        $student->courses()->attach(Course::factory()->create()->id, ['enrolled_at' => now(), 'status' => 'active']);
        $student->studentServices()->create(['service_id' => $service->id, 'price' => 50000]);

        $this->artisan('app:migrate-walk-in-service-applicants')->assertExitCode(0);

        $this->assertDatabaseCount('service_applicants', 0);
    }

    public function test_running_it_twice_does_not_create_duplicates(): void
    {
        $service = Service::factory()->create(['name' => "Driver's License Processing", 'price' => 50000]);
        $student = Student::factory()->create(['phone' => '08022223333']);
        $student->studentServices()->create(['service_id' => $service->id, 'price' => 50000]);

        $this->artisan('app:migrate-walk-in-service-applicants')->assertExitCode(0);
        $this->artisan('app:migrate-walk-in-service-applicants')->assertExitCode(0);

        $this->assertDatabaseCount('service_applicants', 1);
        $this->assertDatabaseCount('service_applications', 1);
    }

    public function test_a_dry_run_reports_without_creating_anything(): void
    {
        $service = Service::factory()->create(['name' => "Driver's License Processing", 'price' => 50000]);
        $student = Student::factory()->create(['phone' => '08033334444']);
        $student->studentServices()->create(['service_id' => $service->id, 'price' => 50000]);

        $this->artisan('app:migrate-walk-in-service-applicants', ['--dry-run' => true])->assertExitCode(0);

        $this->assertDatabaseCount('service_applicants', 0);
        $this->assertDatabaseCount('service_applications', 0);
    }

    public function test_it_reports_nothing_to_migrate_when_the_catalog_services_do_not_exist(): void
    {
        $this->artisan('app:migrate-walk-in-service-applicants')
            ->expectsOutputToContain('nothing to migrate')
            ->assertExitCode(0);
    }
}
