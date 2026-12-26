<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRegistrationRequest;
use App\Models\ActivityLog;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Models\Service;
use App\Models\ServiceApplicant;
use App\Models\ServiceApplication;
use App\Models\ServiceApplicationPayment;
use App\Models\Student;
use App\Models\StudentService;
use App\Services\ServiceApplicationRows;
use App\Services\ServiceApplicationStats;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

/**
 * Driver's License Processing, Learner's Permit, Online Certificate and
 * School Certificate are
 * flat catalog Services (see Service/StudentService) billed independently
 * of any course enrollment - this controller gives each its own
 * standalone section (a combined register-and-pay form as the landing
 * page, plus a separate applicant list) instead of only surfacing as
 * Dashboard widgets, so staff stop treating every paying customer as a
 * "driving student."
 *
 * An already-enrolled Student buying one of these services is still
 * billed through StudentService, since that purchase legitimately belongs
 * on their student profile (the "existing" mode below). Everyone else -
 * "existing_applicant" and "new_applicant" - is billed through
 * ServiceApplication/ServiceApplicant instead: a separate identity from
 * Student, so a license-only visitor is never miscounted as one (see
 * ServiceApplicant for the full rationale).
 */
class ServiceApplicationController extends Controller
{
    /**
     * The catalog Service name backing each live category. See
     * ServiceApplication::CATEGORIES for the full set the dashboard shows.
     */
    public const SERVICE_NAMES = [
        'drivers_license' => "Driver's License Processing",
        'learners_permit' => "Learner's Permit",
        'online_certificate' => 'Online Certificate',
        'school_certificate' => 'School Certificate',
    ];

    public function driversLicenseIndex(): View
    {
        return $this->form("Driver's License Processing", 'driver-license', "Driver's License", 'drivers_license');
    }

    public function learnersPermitIndex(): View
    {
        return $this->form("Learner's Permit", 'learners-permit', "Learner's Permit", 'learners_permit');
    }

    public function onlineCertificateIndex(): View
    {
        return $this->form('Online Certificate', 'online-certificate', 'Online Certificate', 'online_certificate');
    }

    public function schoolCertificateIndex(): View
    {
        return $this->form('School Certificate', 'school-certificate', 'School Certificate', 'school_certificate');
    }

    public function driversLicenseApplicants(Request $request): View
    {
        return $this->applicants($request, "Driver's License Processing", 'driver-license', "Driver's License", 'drivers_license');
    }

    public function learnersPermitApplicants(Request $request): View
    {
        return $this->applicants($request, "Learner's Permit", 'learners-permit', "Learner's Permit", 'learners_permit');
    }

    public function onlineCertificateApplicants(Request $request): View
    {
        return $this->applicants($request, 'Online Certificate', 'online-certificate', 'Online Certificate', 'online_certificate');
    }

    public function schoolCertificateApplicants(Request $request): View
    {
        return $this->applicants($request, 'School Certificate', 'school-certificate', 'School Certificate', 'school_certificate');
    }

    public function driversLicenseStore(StoreServiceRegistrationRequest $request): RedirectResponse
    {
        return $this->store($request, "Driver's License Processing", 'drivers_license');
    }

    public function learnersPermitStore(StoreServiceRegistrationRequest $request): RedirectResponse
    {
        return $this->store($request, "Learner's Permit", 'learners_permit');
    }

    public function onlineCertificateStore(StoreServiceRegistrationRequest $request): RedirectResponse
    {
        return $this->store($request, 'Online Certificate', 'online_certificate');
    }

    public function schoolCertificateStore(StoreServiceRegistrationRequest $request): RedirectResponse
    {
        return $this->store($request, 'School Certificate', 'school_certificate');
    }

    /**
     * The landing page for this section: register an applicant (existing
     * student, existing applicant, or a brand new applicant) and take
     * their payment in one combined form, so staff never have to jump to
     * a separate payment screen to finish the job.
     */
    protected function form(string $serviceName, string $routePrefix, string $title, string $category): View
    {
        $service = Service::where('name', $serviceName)->first();

        if (! $service) {
            return $this->missingServiceView($serviceName, $title);
        }

        return view('service-applications.index', [
            'title' => $title,
            'service' => $service,
            'services' => $this->priceTiersFor($service, $category),
            'routePrefix' => $routePrefix,
            'category' => $category,
            // "Existing Student" (the "already a training student" tab
            // below) means exactly that - a walk-in-only registrant with no
            // course enrollment has no student profile this charge could
            // sensibly land on, so they belong in "Existing Applicant"/"New
            // Applicant" instead, same as everyone else here.
            'students' => Student::whereHas('courses')->orderBy('name')->get(),
            'applicants' => ServiceApplicant::orderBy('name')->get(),
        ]);
    }

    /**
     * The default catalog Service for this category, plus any other
     * active Service a director has tagged with the same category (e.g. a
     * higher walk-in rate alongside the default) - lets the Register form
     * offer a choice of price when one exists, see also
     * resolveSelectedService().
     */
    protected function priceTiersFor(Service $default, string $category): Collection
    {
        return Service::where('id', $default->id)
            ->orWhere(fn ($query) => $query->where('category', $category)->where('is_active', true))
            ->orderBy('price')
            ->get();
    }

    /**
     * Register an applicant and record their payment, all in one action.
     * "existing" charges (or adds to) a StudentService exactly as before.
     * "existing_applicant"/"new_applicant" find-or-create the open
     * ServiceApplication for this category, same "add to it instead of
     * duplicating" behavior, under the new ServiceApplicant identity.
     */
    protected function store(StoreServiceRegistrationRequest $request, string $serviceName, string $category): RedirectResponse
    {
        $service = Service::where('name', $serviceName)->first();

        if (! $service) {
            return Redirect::back()->withErrors(['name' => "The \"{$serviceName}\" service hasn't been set up yet - ask a director to add it under Services first."]);
        }

        $service = $this->resolveSelectedService($request, $service, $category);

        if ($request->validated('mode') === 'existing') {
            return $this->storeForStudent($request, $service);
        }

        return $this->storeForApplicant($request, $service, $category);
    }

    /**
     * The service the staff member actually picked on the Register form
     * (if this category has more than one price tier), falling back to
     * the category's default when none was picked or the id doesn't
     * belong to this category - see priceTiersFor().
     */
    protected function resolveSelectedService(StoreServiceRegistrationRequest $request, Service $default, string $category): Service
    {
        $selected = Service::find($request->validated('service_id'));

        if (! $selected || ($selected->id !== $default->id && $selected->category !== $category)) {
            return $default;
        }

        return $selected;
    }

    protected function storeForStudent(StoreServiceRegistrationRequest $request, Service $service): RedirectResponse
    {
        $student = Student::findOrFail($request->validated('student_id'));

        $studentService = StudentService::firstOrCreate(
            ['student_id' => $student->id, 'service_id' => $service->id],
            ['price' => $service->price, 'external_cost' => $service->external_cost]
        );

        $payment = DB::transaction(function () use ($request, $student, $studentService) {
            $payment = Payment::create([
                'student_id' => $student->id,
                'course_id' => null,
                'amount' => $request->validated('amount'),
                'payment_date' => $request->validated('payment_date'),
                'payment_method' => $request->validated('payment_method'),
                'status' => 'paid',
                'reference_number' => $request->validated('reference_number'),
                'notes' => $request->validated('notes'),
                'recorded_by' => $request->user()->id,
            ]);

            PaymentAllocation::create([
                'payment_id' => $payment->id,
                'allocation_type' => 'service',
                'enrollment_id' => null,
                'student_service_id' => $studentService->id,
                'amount' => $request->validated('amount'),
            ]);

            return $payment;
        });

        $studentService->maybeAutoStartProcessing();

        ActivityLog::record("Registered {$student->name} for {$service->name} and recorded a payment of ₦".number_format((float) $payment->amount, 2));

        return Redirect::route('students.show', $student)->with('status', 'payment-created');
    }

    protected function storeForApplicant(StoreServiceRegistrationRequest $request, Service $service, string $category): RedirectResponse
    {
        $applicant = $request->validated('mode') === 'existing_applicant'
            ? ServiceApplicant::findOrFail($request->validated('service_applicant_id'))
            : ServiceApplicant::create([
                'name' => $request->validated('name'),
                'phone' => $request->validated('phone'),
                'alternative_phone' => $request->validated('alternative_phone'),
                'email' => $request->validated('email'),
                'date_of_birth' => $request->validated('date_of_birth'),
                'address' => $request->validated('address'),
                'created_by' => $request->user()->id,
            ]);

        $application = ServiceApplication::where('service_applicant_id', $applicant->id)
            ->where('category', $category)
            ->whereNotIn('status', ServiceApplication::TERMINAL_STATUSES)
            ->where('status', '!=', 'rejected')
            ->first();

        if (! $application) {
            $application = ServiceApplication::create([
                'service_applicant_id' => $applicant->id,
                'category' => $category,
                'amount' => $service->price,
                'status' => 'new_application',
                'application_date' => now()->toDateString(),
                'registered_by' => $request->user()->id,
            ]);
        }

        DB::transaction(function () use ($request, $application) {
            ServiceApplicationPayment::create([
                'service_application_id' => $application->id,
                'amount' => $request->validated('amount'),
                'payment_method' => $request->validated('payment_method'),
                'paid_at' => $request->validated('payment_date'),
                'reference_number' => $request->validated('reference_number'),
                'notes' => $request->validated('notes'),
                'recorded_by' => $request->user()->id,
            ]);
        });

        if ($application->status === 'new_application' && $application->balance() <= 0) {
            $application->moveToStatus('payment_confirmed', $request->user());
        }

        ActivityLog::record("Registered {$applicant->name} for {$application->categoryLabel()} ({$application->reference}) and recorded a payment of ₦".number_format((float) $request->validated('amount'), 2));

        return Redirect::route('service-applicants.show', $applicant)->with('status', 'payment-created');
    }

    /**
     * The applicant list for one catalog service: stat tiles covering
     * every charge ever made for it - from both existing students and
     * standalone Service Applicants - and a filterable, paginated table
     * of the charges themselves.
     */
    protected function applicants(Request $request, string $serviceName, string $routePrefix, string $title, string $category): View
    {
        $service = Service::where('name', $serviceName)->first();

        if (! $service) {
            return $this->missingServiceView($serviceName, $title);
        }

        $date = $this->exactDate($request);
        $period = $request->query('period', 'all_time');
        $source = $request->query('source');
        $status = $request->query('status');
        $completed = $request->query('completed');
        $outstanding = $request->boolean('outstanding');

        $rows = ServiceApplicationRows::forCategory($category, $service);

        $paymentStatuses = ['paid', 'part_payment', 'unpaid'];

        $rows = ServiceApplicationRows::filterByDate($rows, $date, $period)
            ->when($source, fn (Collection $collection) => $collection->where('source', $source))
            ->when($status && in_array($status, $paymentStatuses, true), fn (Collection $collection) => $collection->where('payment_status', $status))
            ->when($status && ! in_array($status, $paymentStatuses, true), fn (Collection $collection) => $collection->where('status_key', $status))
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

        return view('service-applications.applicants', [
            'title' => $title,
            'service' => $service,
            'routePrefix' => $routePrefix,
            'category' => $category,
            'applications' => $applications,
            'stats' => ServiceApplicationStats::forCategory($category),
            'period' => $period,
            'date' => $date,
            'source' => $source,
            'status' => $status,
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

    /**
     * A friendly stand-in for the raw 404 a missing catalog Service would
     * otherwise cause - production databases aren't guaranteed to have
     * every catalog row the app's code assumes by exact name, so a
     * director renaming or never creating "Driver's License Processing"/
     * "Learner's Permit" shouldn't look like this page is broken.
     */
    protected function missingServiceView(string $serviceName, string $title): View
    {
        return view('service-applications.missing', [
            'title' => $title,
            'serviceName' => $serviceName,
            'suggested' => Service::defaultCatalogEntry($serviceName),
        ]);
    }
}
