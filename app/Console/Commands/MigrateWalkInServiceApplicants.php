<?php

namespace App\Console\Commands;

use App\Http\Controllers\ServiceApplicationController;
use App\Models\ActivityLog;
use App\Models\Service;
use App\Models\ServiceApplicant;
use App\Models\ServiceApplication;
use App\Models\ServiceApplicationPayment;
use App\Models\Student;
use App\Models\StudentService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * A one-time backfill, run manually once after this deploy - not wired
 * into the boot sequence like app:ensure-service-catalog-exists, since
 * this touches historical data rather than ensuring config exists.
 *
 * Before this feature, a walk-in registering for a Driver's Licence,
 * Learner's Permit, Online Certificate or School Certificate was saved as
 * a real Student row (see the old ServiceApplicationController::store())
 * - exactly the miscounting problem the Service Applicants module exists
 * to fix. This finds every such Student (no course enrollment, but a
 * charge for one of these four services) and creates the equivalent
 * ServiceApplicant and ServiceApplication(s) for them, with their payment
 * history preserved.
 *
 * The original Student/StudentService/Payment rows are left completely
 * untouched - their receipts, payment history and any links already sent
 * out keep working exactly as before. This command only adds new rows; it
 * never deletes or edits anything. That does mean these people will show
 * up in both the old Students list and the new Service Applicants
 * register until a separate decision is made about the old rows - this
 * command deliberately doesn't make that call.
 *
 * Safe to run more than once: a Student whose phone number already
 * matches an existing ServiceApplicant is skipped entirely.
 */
class MigrateWalkInServiceApplicants extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-walk-in-service-applicants {--dry-run : Report what would be migrated without creating anything}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'One-time backfill: create Service Applicant profiles for walk-ins that the old Driver\'s License/Learner\'s Permit/Online Certificate/School Certificate flow saved as Student rows';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');

        $serviceIds = Service::whereIn('name', array_values(ServiceApplicationController::SERVICE_NAMES))->pluck('id', 'name');
        $categoryByServiceId = [];
        foreach (ServiceApplicationController::SERVICE_NAMES as $category => $serviceName) {
            if ($serviceIds->has($serviceName)) {
                $categoryByServiceId[$serviceIds[$serviceName]] = $category;
            }
        }

        if (empty($categoryByServiceId)) {
            $this->info('None of the four catalog services exist yet - nothing to migrate.');

            return self::SUCCESS;
        }

        $walkIns = Student::whereDoesntHave('courses')
            ->whereHas('studentServices', fn ($query) => $query->whereIn('service_id', array_keys($categoryByServiceId)))
            ->with(['studentServices' => fn ($query) => $query->whereIn('service_id', array_keys($categoryByServiceId)), 'studentServices.allocations.payment'])
            ->get();

        $migratedApplicants = 0;
        $migratedApplications = 0;
        $skipped = 0;

        foreach ($walkIns as $student) {
            if (ServiceApplicant::where('phone', $student->phone)->exists()) {
                $skipped++;

                continue;
            }

            if ($dryRun) {
                $this->line("Would migrate: {$student->name} ({$student->phone}) - {$student->studentServices->count()} service charge(s).");
                $migratedApplicants++;
                $migratedApplications += $student->studentServices->count();

                continue;
            }

            DB::transaction(function () use ($student, $categoryByServiceId, &$migratedApplications) {
                $applicant = ServiceApplicant::create([
                    'name' => $student->name,
                    'phone' => $student->phone,
                    'email' => $student->email,
                    'date_of_birth' => $student->date_of_birth,
                    'address' => $student->address,
                ]);

                foreach ($student->studentServices as $studentService) {
                    $category = $categoryByServiceId[$studentService->service_id];

                    $application = ServiceApplication::create([
                        'service_applicant_id' => $applicant->id,
                        'category' => $category,
                        'amount' => $studentService->price,
                        'status' => $studentService->processing_status === 'completed' ? 'completed' : ($studentService->amountPaid() > 0 ? 'payment_confirmed' : 'new_application'),
                        'application_date' => $studentService->created_at->toDateString(),
                    ]);
                    $application->forceFill(['created_at' => $studentService->created_at])->save();

                    foreach ($studentService->allocations as $allocation) {
                        if ($allocation->payment->status !== 'paid') {
                            continue;
                        }

                        ServiceApplicationPayment::create([
                            'service_application_id' => $application->id,
                            'amount' => $allocation->amount,
                            'payment_method' => $allocation->payment->payment_method,
                            'paid_at' => $allocation->payment->payment_date,
                            'reference_number' => $allocation->payment->reference_number,
                            'notes' => $allocation->payment->notes,
                        ]);
                    }

                    $migratedApplications++;
                }

                ActivityLog::record("Migrated walk-in \"{$applicant->name}\" from the old Student-based Driver's License/Permit/Certificate flow into Service Applicants (historical backfill)");
            });

            $migratedApplicants++;
        }

        $prefix = $dryRun ? '[dry run] ' : '';
        $this->info("{$prefix}Migrated {$migratedApplicants} applicant(s) with {$migratedApplications} application(s). Skipped {$skipped} already-migrated.");
        $this->comment('The original Student/StudentService/Payment rows were left untouched.');

        return self::SUCCESS;
    }
}
