<?php

namespace App\Services;

use App\Http\Controllers\ServiceApplicationController;
use App\Models\ServiceApplication;
use App\Models\StudentService;

/**
 * One category's figures (Driver's Licence, Learner's Permit, Online
 * Certificate) merged across both of its sources: ServiceApplication rows
 * for people who are not driving-school students, and StudentService
 * charges for students who bought the same flat-fee service. Shared by
 * ServiceApplicationController's per-category applicants() page and the
 * Service Management Dashboard, so the two always agree on the numbers -
 * see ServiceApplicationController and ServiceManagementDashboardController.
 */
class ServiceApplicationStats
{
    /**
     * @return array{total: int, new_applicant: int, existing_student: int, pending: int, completed: int, revenue: float, outstanding: float}
     */
    public static function forCategory(string $category): array
    {
        $serviceName = ServiceApplicationController::SERVICE_NAMES[$category] ?? null;

        $applications = ServiceApplication::where('category', $category)->with('payments')->get();
        $studentServices = $serviceName
            ? StudentService::whereHas('service', fn ($query) => $query->where('name', $serviceName))->with('allocations.payment')->get()
            : collect();

        $applicationRevenue = $applications->sum(fn (ServiceApplication $application) => $application->amountPaid());
        $studentServiceRevenue = $studentServices->sum(fn (StudentService $studentService) => $studentService->amountPaid());

        $applicationOutstanding = $applications->sum(fn (ServiceApplication $application) => $application->balance());
        $studentServiceOutstanding = $studentServices->sum(fn (StudentService $studentService) => $studentService->balance());

        $completed = $applications->filter(fn (ServiceApplication $application) => in_array($application->status, ServiceApplication::TERMINAL_STATUSES, true))->count()
            + $studentServices->where('processing_status', 'completed')->count();

        $total = $applications->count() + $studentServices->count();

        return [
            'total' => $total,
            'new_applicant' => $applications->count(),
            'existing_student' => $studentServices->count(),
            'pending' => $total - $completed,
            'completed' => $completed,
            'revenue' => (float) $applicationRevenue + (float) $studentServiceRevenue,
            'outstanding' => (float) $applicationOutstanding + (float) $studentServiceOutstanding,
        ];
    }

    /**
     * The same figures, summed across every live category (everything
     * except School Certificate, which has no registration flow yet).
     *
     * @return array{total: int, new_applicant: int, existing_student: int, pending: int, completed: int, revenue: float, outstanding: float}
     */
    public static function overall(): array
    {
        $totals = ['total' => 0, 'new_applicant' => 0, 'existing_student' => 0, 'pending' => 0, 'completed' => 0, 'revenue' => 0.0, 'outstanding' => 0.0];

        foreach (array_keys(ServiceApplicationController::SERVICE_NAMES) as $category) {
            foreach (self::forCategory($category) as $key => $value) {
                $totals[$key] += $value;
            }
        }

        return $totals;
    }
}
