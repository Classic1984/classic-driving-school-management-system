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
 * have to open three separate sections to see the whole picture. Driver's
 * Licence, Learner's Permit and Online Certificate have live figures;
 * School Certificate has no registration flow yet and shows as a
 * placeholder card; Driving Lessons links straight to the existing
 * Student section instead of duplicating it.
 */
class ServiceManagementDashboardController extends Controller
{
    public function index(): View
    {
        $cards = [];

        foreach (Categories::SERVICE_NAMES as $category => $serviceName) {
            $cards[$category] = ServiceApplicationStats::forCategory($category);
        }

        $cards['school_certificate'] = ['total' => 0, 'new_applicant' => 0, 'existing_student' => 0, 'pending' => 0, 'completed' => 0, 'revenue' => 0.0, 'outstanding' => 0.0];

        return view('service-applications.dashboard', [
            'cards' => $cards,
            'overall' => ServiceApplicationStats::overall(),
            'totalApplicants' => ServiceApplicant::count(),
            'categories' => ServiceApplication::CATEGORIES,
        ]);
    }
}
