<?php

namespace App\Http\Controllers;

use App\Models\ServiceApplicant;
use App\Models\ServiceApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * A Service Applicant's profile: their personal details and every
 * service application they've ever opened, across every category, with
 * payment history and outstanding balances - Section 8 of the Service
 * Applicants proposal. This is the "one record, multiple services" view
 * staff land on after registering or paying for a walk-in applicant (see
 * ServiceApplicationController::storeForApplicant()).
 */
class ServiceApplicantController extends Controller
{
    /**
     * Every Service Applicant on file - the "Total Service Applicants"
     * drilldown from the Service Management dashboard. Distinct from the
     * combined applications list (ServiceManagementDashboardController)
     * since this counts people, not applications - one applicant can hold
     * several applications across categories.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $applicants = ServiceApplicant::withCount('applications')
            ->with('applications.payments')
            ->when($search, fn ($query) => $query->where(fn ($query) => $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('service-applicants.index', ['applicants' => $applicants, 'search' => $search]);
    }

    public function show(ServiceApplicant $serviceApplicant): View
    {
        $serviceApplicant->load(['applications.payments', 'applications.registeredBy', 'student']);

        return view('service-applicants.show', ['applicant' => $serviceApplicant]);
    }

    /**
     * Move one of this applicant's applications to a new processing
     * status - Director/staff only, logged with who made the change and
     * when (Section 9 and Section 13 of the proposal).
     */
    public function updateStatus(Request $request, ServiceApplicant $serviceApplicant, ServiceApplication $serviceApplication): RedirectResponse
    {
        abort_unless($serviceApplication->service_applicant_id === $serviceApplicant->id, 404);

        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', [...ServiceApplication::workflowFor($serviceApplication->category), 'rejected'])],
        ]);

        $serviceApplication->moveToStatus($validated['status'], $request->user());

        return redirect()->route('service-applicants.show', $serviceApplicant)->with('status', 'status-updated');
    }
}
