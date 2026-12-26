<?php

namespace App\Http\Controllers;

use App\Http\Controllers\ServiceApplicationController as Categories;
use App\Models\ServiceApplicant;
use App\Models\ServiceApplication;
use App\Services\ServiceApplicationRows;
use App\Services\ServiceApplicationStats;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Section 4 of the Service Applicants proposal: one overview of every
 * service CDSMS offers besides driving lessons, so the Director doesn't
 * have to open four separate sections to see the whole picture. Driving
 * Lessons links straight to the existing Student section instead of
 * duplicating it.
 */
class ServiceManagementDashboardController extends Controller
{
    public function index(): View
    {
        $cards = [];

        foreach (Categories::SERVICE_NAMES as $category => $serviceName) {
            $cards[$category] = ServiceApplicationStats::forCategory($category);
        }

        return view('service-applications.dashboard', [
            'cards' => $cards,
            'overall' => ServiceApplicationStats::overall($cards),
            'totalApplicants' => ServiceApplicant::count(),
            'categories' => ServiceApplication::CATEGORIES,
        ]);
    }

    /**
     * The drilldown behind the dashboard's "Total Applications"/"Completed"/
     * "Pending"/"Total Service Revenue"/"Total Outstanding" tiles: every row
     * across every live category, tagged with which one it came from -
     * unlike ServiceApplicationController::applicants(), which is scoped to
     * a single category.
     */
    public function applications(Request $request): View
    {
        $date = $this->exactDate($request);
        $period = $request->query('period', 'all_time');
        $source = $request->query('source');
        $category = $request->query('category');
        $completed = $request->query('completed');
        $outstanding = $request->boolean('outstanding');

        $rows = ServiceApplicationRows::all();

        $rows = ServiceApplicationRows::filterByDate($rows, $date, $period)
            ->when($source, fn (Collection $collection) => $collection->where('source', $source))
            ->when($category, fn (Collection $collection) => $collection->where('category', $category))
            ->when($completed !== null, fn (Collection $collection) => (bool) $completed
                ? $collection->where('completed', true)
                : $collection->where('completed', false)->where('rejected', false))
            ->when($outstanding, fn (Collection $collection) => $collection->where('has_balance', true))
            ->sortByDesc('created_at')
            ->values();

        $page = (int) $request->query('page', 1);
        $perPage = 15;

        $applications = new LengthAwarePaginator(
            $rows->slice(($page - 1) * $perPage, $perPage)->values(),
            $rows->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('service-applications.applications', [
            'applications' => $applications,
            'categories' => Categories::SERVICE_NAMES,
            'period' => $period,
            'date' => $date,
            'source' => $source,
            'category' => $category,
            'completed' => $completed,
            'outstanding' => $outstanding,
        ]);
    }

    /**
     * A specific calendar date to filter by, if the request named a valid
     * one - takes priority over the relative Period filter when present.
     */
    protected function exactDate(Request $request): ?string
    {
        $date = $request->query('date');

        return ($date && \DateTime::createFromFormat('Y-m-d', $date) !== false) ? $date : null;
    }
}
