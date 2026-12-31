<?php

namespace App\Services;

use App\Http\Controllers\ServiceApplicationController;
use App\Models\Service;
use App\Models\ServiceApplication;
use App\Models\StudentService;
use Illuminate\Support\Collection;

/**
 * Builds the plain-array "row" shape used by the per-category applicants
 * list (ServiceApplicationController::applicants()) and the cross-category
 * Service Management drilldowns (ServiceManagementDashboardController),
 * merging StudentService charges (existing, already-enrolled students) and
 * ServiceApplication rows (standalone Service Applicants) into one
 * consistent shape regardless of which table a row actually came from.
 */
class ServiceApplicationRows
{
    public const PERIODS = ['today', 'week', 'month', 'year', 'all_time'];

    /**
     * Every row for one category - what ServiceApplicationController's
     * applicants() page shows.
     */
    public static function forCategory(string $category, ?Service $service): Collection
    {
        $studentRows = $service ? self::studentServiceRows($service) : collect();

        return $studentRows->merge(self::serviceApplicationRows($category));
    }

    /**
     * Every row across every live category, each tagged with its own
     * category - what the Service Management dashboard's drilldowns show.
     */
    public static function all(): Collection
    {
        return collect(ServiceApplicationController::SERVICE_NAMES)
            ->flatMap(function (string $serviceName, string $category) {
                $service = Service::where('name', $serviceName)->first();

                return self::forCategory($category, $service)
                    ->map(fn (array $row) => [...$row, 'category' => $category]);
            })
            ->values();
    }

    /**
     * Every StudentService charge for this catalog Service, as a plain row
     * shaped identically to serviceApplicationRows() below, so both can be
     * merged, filtered and sorted together without caring which table a
     * row actually came from.
     */
    protected static function studentServiceRows(Service $service): Collection
    {
        return collect(StudentService::where('service_id', $service->id)
            ->with('student.courses')
            ->get()
            ->map(function (StudentService $studentService) {
                $isWalkIn = $studentService->student->courses->isEmpty();

                return [
                    'type' => 'student_service',
                    'source' => $isWalkIn ? 'walk_in' : 'existing_student',
                    'created_at' => $studentService->created_at,
                    'name' => $studentService->student->name,
                    'identifier' => $studentService->student->student_id_number,
                    'price' => (float) $studentService->price,
                    'payment_status' => $studentService->status(),
                    'has_balance' => $studentService->balance() > 0,
                    'status_key' => $studentService->processing_status,
                    'status_label' => $studentService->processingStatusLabel(),
                    'status_color' => ['not_started' => 'gray', 'processing' => 'blue', 'completed' => 'green'][$studentService->processing_status],
                    'completed' => $studentService->processing_status === 'completed',
                    'rejected' => false,
                    'view_url' => route('students.show', $studentService->student_id),
                ];
            })
            ->all());
    }

    /**
     * Every ServiceApplication for this category, shaped the same way as
     * studentServiceRows() above.
     */
    protected static function serviceApplicationRows(string $category): Collection
    {
        $statusColors = [
            'new_application' => 'gray',
            'payment_confirmed' => 'blue',
            'processing' => 'blue',
            'awaiting_approval' => 'amber',
            'completed' => 'green',
            'collected' => 'green',
            'rejected' => 'red',
        ];

        return collect(ServiceApplication::where('category', $category)
            ->with(['applicant', 'payments'])
            ->get()
            ->map(fn (ServiceApplication $application) => [
                'type' => 'service_application',
                'source' => 'walk_in',
                'created_at' => $application->created_at,
                'name' => $application->applicant->name,
                'identifier' => $application->reference,
                'price' => (float) $application->amount,
                'payment_status' => $application->paymentStatus(),
                'has_balance' => $application->balance() > 0,
                'status_key' => $application->status,
                'status_label' => $application->statusLabel(),
                'status_color' => $statusColors[$application->status],
                'completed' => in_array($application->status, ServiceApplication::TERMINAL_STATUSES, true),
                'rejected' => $application->status === 'rejected',
                'view_url' => route('service-applicants.show', $application->service_applicant_id),
            ])
            ->all());
    }

    public static function filterByDate(Collection $rows, ?string $date, string $period): Collection
    {
        if ($date !== null) {
            return $rows->filter(fn (array $row) => $row['created_at']->toDateString() === $date);
        }

        if (! in_array($period, self::PERIODS, true) || $period === 'all_time') {
            return $rows;
        }

        return $rows->filter(function (array $row) use ($period) {
            $createdAt = $row['created_at'];

            return match ($period) {
                'today' => $createdAt->isToday(),
                'week' => $createdAt->between(now()->startOfWeek(), now()->endOfWeek()),
                'month' => $createdAt->year === now()->year && $createdAt->month === now()->month,
                'year' => $createdAt->year === now()->year,
                default => true,
            };
        });
    }

    /**
     * The query-builder equivalent of filterByDate() above, for callers
     * (ServiceApplicationStats, the Service Management dashboard's
     * applicant count) that can push the same date window down into SQL
     * instead of filtering an already-loaded collection.
     *
     * @template TModel of \Illuminate\Database\Eloquent\Model
     * @param  \Illuminate\Database\Eloquent\Builder<TModel>  $query
     * @return \Illuminate\Database\Eloquent\Builder<TModel>
     */
    public static function scopeQueryToPeriod($query, ?string $date, string $period)
    {
        if ($date !== null) {
            return $query->whereDate('created_at', $date);
        }

        if (! in_array($period, self::PERIODS, true) || $period === 'all_time') {
            return $query;
        }

        return match ($period) {
            'today' => $query->whereDate('created_at', now()->toDateString()),
            'week' => $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $query->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month),
            'year' => $query->whereYear('created_at', now()->year),
            default => $query,
        };
    }

    /**
     * The human-readable range a period resolves to right now, e.g. "Dec
     * 1 - Dec 31, 2026" for 'month' - what the Service Management
     * dashboard's period picker shows next to the dropdown.
     */
    public static function periodLabel(?string $date, string $period): string
    {
        if ($date !== null) {
            return \Illuminate\Support\Carbon::parse($date)->format('M j, Y');
        }

        [$start, $end] = match ($period) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'month' => [now()->startOfMonth(), now()->endOfMonth()],
            'year' => [now()->startOfYear(), now()->endOfYear()],
            default => [null, null],
        };

        if ($start === null) {
            return __('All Time');
        }

        return $start->isSameDay($end)
            ? $start->format('M j, Y')
            : $start->format('M j').' – '.$end->format('M j, Y');
    }
}
