<?php

namespace App\Http\Controllers;

use App\Http\Controllers\ServiceApplicationController as Categories;
use App\Models\ServiceApplicant;
use App\Models\ServiceApplication;
use App\Services\ServiceApplicationStats;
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
            'overall' => ServiceApplicationStats::overall(),
            'totalApplicants' => ServiceApplicant::count(),
            'categories' => ServiceApplication::CATEGORIES,
        ]);
    }
}
