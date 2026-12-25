<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AssessmentRequest;
use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\CorporatePayment;
use App\Models\DiscountRequest;
use App\Models\Enrollment;
use App\Models\EnrollmentUpgradeRequest;
use App\Models\Expense;
use App\Models\Instructor;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Student;
use App\Models\StudentCorrectionRequest;
use App\Models\StudentService;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $stats = [
            'students' => Student::count(),
            // A student is only ever "in a program" via a course enrollment -
            // walk-in services (Learner's Permit, Driver's License
            // Processing, Online Certificate) are billed independently of
            // any course, so a student with no enrollment at all is someone
            // who came in only for one of those, never a training program.
            'students_in_program' => Student::whereHas('courses')->count(),
            'students_walkin_only' => Student::whereDoesntHave('courses')->count(),
            // Includes corporate invoice payments (e.g. one just recorded
            // against an invoice converted from a quotation) alongside
            // individual student payments - both are real money received
            // by the school today.
            'payments' => Payment::where('status', 'paid')->whereDate('payment_date', today())->sum('amount')
                + CorporatePayment::whereDate('payment_date', today())->sum('amount'),
            'instructors' => Instructor::where('status', 'active')->count(),
            'certificates' => Certificate::count(),
            'new_leads' => Lead::where('status', 'new')->count(),
        ];

        $newStudentTotals = [
            'today' => Student::whereDate('enrollment_date', today())->count(),
            // Bounds are cast to plain dates (not left as Carbon datetimes,
            // which stringify with a time component) - enrollment_date is
            // a date column, and comparing it against a "00:00:00"-suffixed
            // lower bound string would silently exclude a Monday
            // enrollment (its stored value sorts before the bound).
            'week' => Student::whereBetween('enrollment_date', [now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString()])->count(),
            'month' => Student::whereYear('enrollment_date', now()->year)
                ->whereMonth('enrollment_date', now()->month)
                ->count(),
            'year' => Student::whereYear('enrollment_date', now()->year)->count(),
        ];

        $paymentTotals = null;

        // "This Week" is a calendar week (Mon-Sun), which can straddle a
        // month boundary - e.g. a week that starts on the last day of
        // August and ends in September includes an August payment that
        // "This Month" correctly excludes, so the week total can look
        // larger than the month total even though nothing's wrong with
        // the data. $paymentPeriodRanges spells out the actual dates so
        // that overlap is visible instead of looking like a bug.
        $paymentPeriodRanges = null;

        if ($request->user()->isDirector()) {
            // Bounds are cast to plain dates for the same reason as
            // $newStudentTotals['week'] above - payment_date is a date
            // column, and an uncast Carbon lower bound (which stringifies
            // with a "00:00:00" time component) would silently exclude a
            // payment recorded on the Monday the week starts.
            //
            // whereDate() (not whereBetween()) on both ends for the same
            // reason the corporateQuery() scope in PaymentController uses
            // it: a "date" cast's format suffix (payment_date => 'date:
            // Y-m-d') only controls serialization, not what's actually
            // written to the column, so a row saved from a raw Carbon
            // instance can carry a time component - whereBetween() against
            // plain-date bounds would then exclude it via string
            // comparison, whereDate() doesn't care.
            $weekStart = now()->startOfWeek()->toDateString();
            $weekEnd = now()->endOfWeek()->toDateString();

            $paymentTotals = [
                'week' => Payment::where('status', 'paid')
                    ->whereDate('payment_date', '>=', $weekStart)
                    ->whereDate('payment_date', '<=', $weekEnd)
                    ->sum('amount')
                    + CorporatePayment::whereDate('payment_date', '>=', $weekStart)
                        ->whereDate('payment_date', '<=', $weekEnd)
                        ->sum('amount'),
                'month' => Payment::where('status', 'paid')
                    ->whereYear('payment_date', now()->year)
                    ->whereMonth('payment_date', now()->month)
                    ->sum('amount')
                    + CorporatePayment::whereYear('payment_date', now()->year)
                        ->whereMonth('payment_date', now()->month)
                        ->sum('amount'),
                'all_time' => Payment::where('status', 'paid')->sum('amount') + CorporatePayment::sum('amount'),
            ];

            $paymentPeriodRanges = [
                'week' => now()->startOfWeek()->format('M j').' – '.now()->endOfWeek()->format('M j'),
                'month' => now()->startOfMonth()->format('F Y'),
            ];
        }

        // Once an enrollment actually goes overdue, the system locks it on
        // its own (see Enrollment::applyLockingRules()) - but only the next
        // time something calls refreshStatus()/reconcile() on that specific
        // enrollment (a payment, the daily app:refresh-enrollment-locks job,
        // or someone trying to log attendance). Until then, its persisted
        // status column still says "active" even though it's overdue in
        // reality - which previously meant a student could go missing from
        // the Locked tile below for up to a day, only to be "discovered"
        // locked when staff tried to log their training. Refreshing every
        // active enrollment here closes that gap for anyone looking at the
        // dashboard; refreshStatus() only writes when the computed status
        // actually changed, so this is a no-op for everyone already correct.
        Enrollment::where('status', 'active')->get()->each->refreshStatus();

        // Every "pending/outstanding payments" figure below (the KPI total,
        // its list, the count, and the "Upcoming Payments" card) is meant to
        // be everyone who owes money and ISN'T locked yet - a locked
        // student's balance is already represented by the Locked Balance
        // tile, so including them here too would double-count the same
        // balance under two different widgets. A completed enrollment can
        // still owe a balance (training completion doesn't clear it), so
        // only "locked" is excluded here, not "completed". Querying fresh
        // (rather than reusing the collection refreshStatus() just iterated)
        // picks up any status changes the refresh above just persisted.
        $outstandingEnrollments = Enrollment::with(['student', 'course'])
            ->get()
            ->filter(fn (Enrollment $enrollment) => $enrollment->balance() > 0 && $enrollment->status !== 'locked');

        $upcomingPayments = $outstandingEnrollments
            ->sortBy(fn (Enrollment $enrollment) => $enrollment->due_date?->timestamp ?? PHP_INT_MAX)
            ->values();

        $trainingProgress = Enrollment::with(['student', 'course'])
            ->latest('enrolled_at')
            ->take(8)
            ->get();
        $trainingProgressTotalEnrollments = Enrollment::count();

        // Real aggregate counts across every enrollment, not just the
        // handful of cards shown above - plus the actual records behind
        // each count, so the dashboard can let someone click a count and
        // see exactly the students it was computed from.
        $trainingProgressBreakdown = Enrollment::trainingProgressBreakdown();
        $trainingProgressStats = $trainingProgressBreakdown['stats'];
        $trainingProgressGroups = $trainingProgressBreakdown['groups'];

        // Every actively-enrolled student is expected the moment today's
        // training day starts; checking in (a present/late training log)
        // moves them into Present, and anyone left over is still Absent -
        // live, all day - until app:finalize-daily-attendance seals the
        // day's roster after closing. Courses only carry a coarse
        // weekday/weekend schedule, not specific days: weekend-schedule
        // courses meet Saturdays only, everything else meets Mon-Fri, and
        // nobody is expected Sunday (the school is closed).
        [$presentToday, $absentToday] = $this->todaysAttendanceRoster();

        $lockedEnrollments = Enrollment::where('status', 'locked')
            ->with(['student', 'course'])
            ->latest('updated_at')
            ->get();

        // Same "N training day(s) remaining" threshold that triggers the
        // automatic reminder text (see maybeNotifyDaysRemaining()) - this
        // is the list behind that count, not just the number.
        $approachingCompletionEnrollments = Enrollment::where('status', 'active')
            ->with(['student', 'course'])
            ->get()
            // remainingTrainingDays() runs a fresh attendance query every
            // call - compute it once per enrollment here (stashed as a
            // plain runtime attribute the view can reuse) instead of
            // calling it again for filtering, sorting, and display.
            ->each(fn (Enrollment $enrollment) => $enrollment->remainingDays = $enrollment->remainingTrainingDays())
            ->filter(fn (Enrollment $enrollment) => $enrollment->remainingDays > 0
                && $enrollment->remainingDays <= Enrollment::TRAINING_DAYS_REMAINING_THRESHOLD)
            ->sortBy('remainingDays')
            ->values();

        $trainingStats = [
            'today' => $this->distinctStudentsTrained(today(), today()),
            'week' => $this->distinctStudentsTrained(now()->startOfWeek(), now()->endOfWeek()),
            'month' => $this->distinctStudentsTrained(now()->startOfMonth(), now()->endOfMonth()),
            'year' => $this->distinctStudentsTrained(now()->startOfYear(), now()->endOfYear()),
        ];

        $absenceStats = [
            'today' => $this->distinctStudentsAbsent(today(), today()),
            'week' => $this->distinctStudentsAbsent(now()->startOfWeek(), now()->endOfWeek()),
            'month' => $this->distinctStudentsAbsent(now()->startOfMonth(), now()->endOfMonth()),
            'year' => $this->distinctStudentsAbsent(now()->startOfYear(), now()->endOfYear()),
        ];

        // Only services with a tracked turnaround (processing_days set)
        // produce a meaningful progress figure - see
        // StudentService::processingProgressPercent().
        $serviceProcessing = StudentService::where('processing_status', 'processing')
            ->whereHas('service', fn ($query) => $query->whereNotNull('processing_days'))
            ->with(['student', 'service'])
            ->get()
            ->sortBy(fn (StudentService $studentService) => $studentService->expectedReadyAt())
            ->values();

        // Learner's Permit and Online Certificate both have no tracked
        // turnaround (they're usually issued same-day), so neither ever
        // appears in the Service Processing widget above - this is their
        // own list of students still waiting, oldest charge first, so a
        // request that's lingered past the usual same-day turnaround
        // stands out.
        $learnersPermitRequests = $this->pendingRequestsFor("Learner's Permit", 'permit_page', $request);
        $onlineCertificateRequests = $this->pendingRequestsFor('Online Certificate', 'certificate_page', $request);

        // Driver's License Processing does have a tracked turnaround, so
        // once it's marked "processing" it already shows above with a
        // progress bar - this only covers the gap before that: charged,
        // but processing hasn't been started yet.
        $driversLicenseRequests = StudentService::whereHas('service', fn ($query) => $query->where('name', "Driver's License Processing"))
            ->where('processing_status', 'not_started')
            ->with(['student', 'service'])
            ->orderBy('created_at', $request->query('license_page_sort') === 'latest' ? 'desc' : 'asc')
            ->paginate(10, ['*'], 'license_page')
            ->withQueryString();

        // Widget-level summary tiles (Total Students / Charged / Paid /
        // Obtained) cover every charge ever made for the service, not just
        // the still-pending ones listed below them.
        $learnersPermitStats = $this->serviceRequestStats("Learner's Permit");
        $onlineCertificateStats = $this->serviceRequestStats('Online Certificate');
        $driversLicenseStats = $this->serviceRequestStats("Driver's License Processing");

        // Programme Upgrade Window: every active enrollment that actually has
        // a longer programme to upgrade into, split into the two states
        // staff care about - split here rather than in the view so each
        // half can be counted and listed independently behind its own
        // dashboard widget.
        $upgradeCandidates = Enrollment::where('status', '!=', 'completed')
            ->with(['student', 'course'])
            ->get()
            ->filter(fn (Enrollment $enrollment) => $enrollment->eligibleUpgradeCourses()->isNotEmpty());

        $upgradeEligible = $upgradeCandidates
            ->filter(fn (Enrollment $enrollment) => $enrollment->isWithinUpgradeWindow())
            ->sortBy(fn (Enrollment $enrollment) => $enrollment->attendedDays())
            ->values();

        $upgradeClosed = $upgradeCandidates
            ->filter(fn (Enrollment $enrollment) => ! $enrollment->isWithinUpgradeWindow())
            ->sortByDesc(fn (Enrollment $enrollment) => $enrollment->attendedDays())
            ->values();

        $completedEnrollments = Enrollment::where('status', 'completed')->with(['student', 'course'])->get();

        // At-Risk Students: active enrollments that still owe money and are
        // also showing early signs of dropping out (no training login well
        // past the automatic check-in text) or defaulting (balance due
        // soon, before it goes overdue and locks on its own) - a proactive
        // watchlist for staff to follow up on, rather than only finding out
        // after the fact once an enrollment is already locked. A fully
        // paid student who simply hasn't trained in a while is never
        // flagged here - see Enrollment::isAttendanceRisk(). "High" risk
        // (both signals at once) is shown before "medium" (either signal
        // alone).
        $atRiskEnrollments = Enrollment::where('status', 'active')
            // student.corporateCompany.invoices is for
            // isCorporateSponsorOverdue() (via isAtRisk()/riskLevel() below)
            // - without it, checking each corporate-sponsored student's
            // sponsor for an overdue invoice would run one extra query per
            // student instead of one query total.
            ->with(['student.corporateCompany.invoices', 'course'])
            ->get()
            ->filter(fn (Enrollment $enrollment) => $enrollment->isAtRisk())
            ->sortByDesc(fn (Enrollment $enrollment) => ($enrollment->riskLevel() === 'high' ? 1000 : 0) + $enrollment->daysSinceLastTraining())
            ->values();

        // Revenue Leakage: money already earned but never collected. The
        // training fee itself can never leak this way - an enrollment can't
        // be marked completed while it still has a training balance (see
        // EnrollmentController::complete()) - but a completed enrollment's
        // certificate fees, and a service already marked "completed"
        // (delivered), have no such guard, so they can sit unpaid
        // indefinitely once nobody has a reason to look at that student
        // again.
        $leakedCertificateFees = $completedEnrollments->load(['student', 'course'])
            ->flatMap(function (Enrollment $enrollment) {
                $rows = collect();

                if ($enrollment->onlineCertificateBalance() > 0) {
                    $rows->push([
                        'student' => $enrollment->student,
                        'label' => "Online Certificate — {$enrollment->course->name}",
                        'balance' => $enrollment->onlineCertificateBalance(),
                        'since' => $enrollment->updated_at,
                    ]);
                }

                if ($enrollment->studentCertificateBalance() > 0) {
                    $rows->push([
                        'student' => $enrollment->student,
                        'label' => "Student Certificate — {$enrollment->course->name}",
                        'balance' => $enrollment->studentCertificateBalance(),
                        'since' => $enrollment->updated_at,
                    ]);
                }

                return $rows;
            });

        $leakedServiceFees = StudentService::where('processing_status', 'completed')
            ->with(['student', 'service'])
            ->get()
            ->filter(fn (StudentService $studentService) => $studentService->balance() > 0)
            ->map(fn (StudentService $studentService) => [
                'student' => $studentService->student,
                'label' => $studentService->service->name,
                'balance' => $studentService->balance(),
                'since' => $studentService->updated_at,
            ]);

        $revenueLeakage = $leakedCertificateFees->concat($leakedServiceFees)
            ->sortByDesc('balance')
            ->values();

        // Top-line KPI cards: the numbers a Director should see at a glance
        // without reading any of the detail widgets below.
        $kpis = [
            'active_students' => Student::where('status', 'active')->count(),
            'training_today' => $trainingStats['today'],
            'pending_payments' => $outstandingEnrollments->sum(fn (Enrollment $enrollment) => $enrollment->balance()),
            'completed_training' => $completedEnrollments->count(),
            'active_vehicles' => Vehicle::where('status', 'active')->count(),
            'certificates_due' => $completedEnrollments->filter(fn (Enrollment $enrollment) => ! $enrollment->hasCertificate())->count(),
            'revenue_leakage' => $revenueLeakage->sum('balance'),
            'at_risk_students' => $atRiskEnrollments->count(),
        ];

        // The exact records behind each KPI card above, normalized to one
        // row shape (name/href/meta/detail) so a click can show precisely
        // what that number was computed from - never an approximation.
        $studentsTrainedTodayAttendances = Attendance::where('status', 'present')
            ->whereDate('date', today())
            ->with(['student', 'course'])
            ->latest('created_at')
            ->get()
            ->unique('student_id')
            ->values();

        $kpiGroups = [
            'active_students' => Student::where('status', 'active')->latest('created_at')->get()
                ->map(fn (Student $student) => [
                    'name' => $student->name,
                    'href' => route('students.show', $student->id),
                    'meta' => null,
                    'detail' => null,
                ]),
            'training_today' => $studentsTrainedTodayAttendances
                ->map(fn (Attendance $attendance) => [
                    'name' => $attendance->student->name,
                    'href' => route('students.show', $attendance->student_id),
                    'meta' => $attendance->course->name,
                    'detail' => $attendance->created_at->format('g:i A'),
                ]),
            'pending_payments' => $outstandingEnrollments
                ->map(fn (Enrollment $enrollment) => [
                    'name' => $enrollment->student->name,
                    'href' => route('students.show', $enrollment->student_id),
                    'meta' => $enrollment->course->name,
                    'detail' => '₦'.number_format($enrollment->balance(), 2),
                ])->values(),
            'completed_training' => $completedEnrollments
                ->map(fn (Enrollment $enrollment) => [
                    'name' => $enrollment->student->name,
                    'href' => route('students.show', $enrollment->student_id),
                    'meta' => $enrollment->course->name,
                    'detail' => null,
                ]),
            'active_vehicles' => Vehicle::where('status', 'active')->latest('created_at')->get()
                ->map(fn (Vehicle $vehicle) => [
                    'name' => $vehicle->name,
                    'href' => route('vehicles.show', $vehicle->id),
                    'meta' => $vehicle->plate_number,
                    'detail' => null,
                ]),
            'certificates_due' => $completedEnrollments
                ->filter(fn (Enrollment $enrollment) => ! $enrollment->hasCertificate())
                ->values()
                ->map(fn (Enrollment $enrollment) => [
                    'name' => $enrollment->student->name,
                    'href' => route('students.show', $enrollment->student_id),
                    'meta' => $enrollment->course->name,
                    'detail' => null,
                ]),
            'revenue_leakage' => $revenueLeakage
                ->map(fn (array $leak) => [
                    'name' => $leak['student']->name,
                    'href' => route('students.show', $leak['student']->id),
                    'meta' => $leak['label'],
                    'detail' => '₦'.number_format($leak['balance'], 2),
                ]),
            'at_risk_students' => $atRiskEnrollments
                ->map(fn (Enrollment $enrollment) => [
                    'name' => $enrollment->student->name,
                    'href' => route('students.show', $enrollment->student_id),
                    'meta' => $enrollment->course->name,
                    'detail' => __(ucfirst($enrollment->riskLevel())).' '.__('risk'),
                ]),
        ];

        $todaysAttendance = Attendance::where('status', 'present')->whereDate('date', today());

        // Backing list for the "Revenue Today" modal - who paid today, how
        // much, and what for, not just the summed total shown on the card
        // itself. Combines individual student payments (via description(),
        // which also loads what that reads: each allocation's
        // enrollment/course or student service) with corporate invoice
        // payments, normalized to one shape since they don't share a model.
        $todaysStudentPayments = Payment::where('status', 'paid')
            ->whereDate('payment_date', today())
            ->with(['student', 'allocations.enrollment.course', 'allocations.studentService.service'])
            ->get()
            ->map(fn (Payment $payment) => [
                'type' => 'student',
                'name' => $payment->student->name,
                'href' => route('students.show', $payment->student_id),
                'detail' => $payment->description(),
                'amount' => (float) $payment->amount,
                'paid_at' => $payment->payment_date,
            ]);

        $todaysCorporatePayments = CorporatePayment::whereDate('payment_date', today())
            ->with('invoice.company')
            ->get()
            ->map(fn (CorporatePayment $payment) => [
                'type' => 'corporate',
                'name' => $payment->invoice->company->name,
                'href' => route('corporate-invoices.show', $payment->corporate_invoice_id),
                'detail' => __('Invoice :number', ['number' => $payment->invoice->invoice_number]),
                'amount' => (float) $payment->amount,
                'paid_at' => $payment->payment_date,
            ]);

        $todaysPayments = $todaysStudentPayments->concat($todaysCorporatePayments)
            ->sortByDesc('paid_at')
            ->values();

        // Today's Operations: a same-day snapshot, distinct from the KPI
        // cards above (which are cumulative/current totals) - what
        // actually happened or needs attention today specifically.
        $todaysOperations = [
            'students_trained' => $trainingStats['today'],
            'training_sessions' => (clone $todaysAttendance)->count(),
            'instructors_active' => (clone $todaysAttendance)->distinct('instructor_id')->count('instructor_id'),
            'vehicles_in_use' => (clone $todaysAttendance)->whereNotNull('vehicle_id')->distinct('vehicle_id')->count('vehicle_id'),
            'payments_received_today' => $stats['payments'],
            'payments_pending_count' => $outstandingEnrollments->count(),
            'approaching_completion' => $approachingCompletionEnrollments->count(),
            // Reuses $lockedEnrollments (already refreshed live above)
            // rather than a separate query, so this count can never drift
            // from the list the tile actually links to.
            'locked_students' => $lockedEnrollments->count(),
            'pending_approvals' => DiscountRequest::where('status', 'pending')->count()
                + StudentCorrectionRequest::where('status', 'pending')->count()
                + AssessmentRequest::where('status', 'pending')->count()
                + EnrollmentUpgradeRequest::where('status', 'pending')->count()
                + Expense::where('status', 'pending')->count(),
        ];

        // Revenue Trend widget (Director-only, same gating as $paymentTotals
        // above): fetches 12 months so the displayed 6-month window can be
        // compared against the 6 months before it - oldest first, each a
        // real figure, not a projection or placeholder.
        $revenueTrendFull = $request->user()->isDirector()
            ? $this->monthlyTrend(12, fn (Carbon $start, Carbon $end) => Payment::where('status', 'paid')
                ->whereDate('payment_date', '>=', $start->toDateString())
                ->whereDate('payment_date', '<=', $end->toDateString())
                ->sum('amount')
                + CorporatePayment::whereDate('payment_date', '>=', $start->toDateString())
                    ->whereDate('payment_date', '<=', $end->toDateString())
                    ->sum('amount'))
            : null;
        $revenueTrend = $revenueTrendFull ? array_slice($revenueTrendFull, 6) : null;
        $revenueMomChange = $revenueTrendFull
            ? $this->percentChange($revenueTrendFull[11]['value'], $revenueTrendFull[10]['value'])
            : null;
        $revenuePeriodChange = $revenueTrendFull
            ? $this->percentChange(
                array_sum(array_column(array_slice($revenueTrendFull, 6, 6), 'value')),
                array_sum(array_column(array_slice($revenueTrendFull, 0, 6), 'value'))
            )
            : null;

        // Registration Trend widget: new students by enrollment_date, same
        // 12-month fetch/6-month display split as above - visible to every
        // role, unlike revenue.
        $registrationTrendFull = $this->monthlyTrend(12, fn (Carbon $start, Carbon $end) => Student::whereDate('enrollment_date', '>=', $start->toDateString())
            ->whereDate('enrollment_date', '<=', $end->toDateString())
            ->count());
        $registrationTrend = array_slice($registrationTrendFull, 6);
        $registrationMomChange = $this->percentChange($registrationTrendFull[11]['value'], $registrationTrendFull[10]['value']);
        $registrationPeriodChange = $this->percentChange(
            array_sum(array_column(array_slice($registrationTrendFull, 6, 6), 'value')),
            array_sum(array_column(array_slice($registrationTrendFull, 0, 6), 'value'))
        );

        // Recent Activity widget: the existing system-wide activity log,
        // most recent first - the same model/relationship already powering
        // the Activity Log page, just the latest handful of it.
        $recentActivity = ActivityLog::with('user')->latest('created_at')->take(8)->get();

        return view('dashboard', compact('stats', 'newStudentTotals', 'paymentTotals', 'paymentPeriodRanges', 'todaysPayments', 'upcomingPayments', 'trainingProgress', 'trainingProgressTotalEnrollments', 'trainingProgressStats', 'trainingProgressGroups', 'presentToday', 'absentToday', 'trainingStats', 'absenceStats', 'lockedEnrollments', 'serviceProcessing', 'upgradeEligible', 'upgradeClosed', 'kpis', 'kpiGroups', 'todaysOperations', 'revenueLeakage', 'learnersPermitRequests', 'onlineCertificateRequests', 'driversLicenseRequests', 'learnersPermitStats', 'onlineCertificateStats', 'driversLicenseStats', 'atRiskEnrollments', 'approachingCompletionEnrollments', 'revenueTrend', 'revenueMomChange', 'revenuePeriodChange', 'registrationTrend', 'registrationMomChange', 'registrationPeriodChange', 'recentActivity'));
    }

    /**
     * A {label, value} series for the given month and the (months - 1)
     * before it, oldest first - $metric receives each month's
     * start-of-month/end-of-month bounds and returns that month's figure.
     * Shared by the Revenue Trend and Registration Trend dashboard widgets
     * so both read the same window the same way.
     *
     * @return list<array{label: string, value: float}>
     */
    protected function monthlyTrend(int $months, \Closure $metric): array
    {
        return collect(range($months - 1, 0))
            ->map(function (int $monthsAgo) use ($metric) {
                $start = now()->subMonthsNoOverflow($monthsAgo)->startOfMonth();
                $end = now()->subMonthsNoOverflow($monthsAgo)->endOfMonth();

                return [
                    'label' => $start->format('M'),
                    'month' => $start->format('Y-m'),
                    'value' => (float) $metric($start, $end),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Percent change from $previous to $current, for the Revenue/
     * Registration Trend widgets' "vs Last Month"/"vs Previous Period"
     * callouts. Null when $previous is 0 - "up 100%" or similar off a zero
     * base is a meaningless percentage, not a real comparison, so the
     * widget omits the callout entirely rather than show one.
     */
    protected function percentChange(float $current, float $previous): ?float
    {
        if ($previous <= 0) {
            return null;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }

    /**
     * Every not-yet-completed charge for the named catalog service, oldest
     * first by default (or newest first when the widget's own "{page}_sort"
     * query parameter is "latest") - shared by the Learner's Permit and
     * Online Certificate widgets, which (unlike Driver's License Processing)
     * have no tracked turnaround and so never appear in the Service
     * Processing widget in any state. Paginated under its own page-name
     * query parameter so the two widgets (and the Driver's License
     * Requests one) can each page independently on the same dashboard.
     */
    protected function pendingRequestsFor(string $serviceName, string $pageName, Request $request): LengthAwarePaginator
    {
        return StudentService::whereHas('service', fn ($query) => $query->where('name', $serviceName))
            ->where('processing_status', '!=', 'completed')
            ->with(['student', 'service'])
            ->orderBy('created_at', $request->query("{$pageName}_sort") === 'latest' ? 'desc' : 'asc')
            ->paginate(10, ['*'], $pageName)
            ->withQueryString();
    }

    /**
     * Widget-level summary for a catalog service's requests: how many
     * distinct students have ever been charged for it, how many charges
     * that is in total, how many are fully paid, and how many have reached
     * "completed" (i.e. obtained/delivered) - across every charge for the
     * service, not just the still-pending ones the widget lists below (the
     * widget itself, stats included, only renders while at least one charge
     * is still pending - see the isNotEmpty() check around each @include in
     * dashboard.blade.php).
     *
     * The "paid" amount is summed in a single query (via withSum) rather
     * than calling StudentService::status() per row, which would otherwise
     * re-query payment allocations once or twice for every historical
     * charge the service has ever had.
     *
     * @return array{total_students: int, charged: int, paid: int, completed: int}
     */
    protected function serviceRequestStats(string $serviceName): array
    {
        $charges = StudentService::whereHas('service', fn ($query) => $query->where('name', $serviceName))
            ->withSum(['allocations as amount_paid' => fn ($query) => $query->whereHas('payment', fn ($paymentQuery) => $paymentQuery->where('status', 'paid'))], 'amount')
            ->get();

        return [
            'total_students' => $charges->pluck('student_id')->unique()->count(),
            'charged' => $charges->count(),
            'paid' => $charges->filter(function (StudentService $charge) {
                $amountPaid = (float) $charge->amount_paid;

                return $amountPaid > 0 && $amountPaid >= (float) $charge->price;
            })->count(),
            'completed' => $charges->where('processing_status', 'completed')->count(),
        ];
    }

    /**
     * Count of distinct students with at least one saved "present" training
     * login in the given date range - actual training activity, not
     * expected attendance.
     */
    protected function distinctStudentsTrained($from, $to): int
    {
        return Attendance::where('status', 'present')
            ->whereDate('date', '>=', $from->toDateString())
            ->whereDate('date', '<=', $to->toDateString())
            ->distinct('student_id')
            ->count('student_id');
    }

    /**
     * Distinct students marked absent (by app:finalize-daily-attendance)
     * within the given date range - the same shape as
     * distinctStudentsTrained() above, just counting the other side of
     * the daily roster.
     */
    protected function distinctStudentsAbsent($from, $to): int
    {
        return Attendance::where('status', 'absent')
            ->whereDate('date', '>=', $from->toDateString())
            ->whereDate('date', '<=', $to->toDateString())
            ->distinct('student_id')
            ->count('student_id');
    }

    /**
     * The live Present/Absent split for today's training day: everyone
     * who's checked in so far (Present) versus every actively-enrolled
     * student expected today who hasn't (Absent) - mirrors the rule
     * app:finalize-daily-attendance uses to seal the day after closing.
     *
     * @return array{0: Collection, 1: Collection}
     */
    protected function todaysAttendanceRoster(): array
    {
        $today = now();

        // The school is closed Sundays - nobody is expected, so nobody
        // can be marked absent either.
        if ($today->isSunday()) {
            return [collect(), collect()];
        }

        $presentToday = Attendance::whereDate('date', today())
            ->whereIn('status', ['present', 'late'])
            ->with(['student', 'course', 'instructor'])
            ->latest('created_at')
            ->get();

        $loggedStudentIds = Attendance::whereDate('date', today())->pluck('student_id');

        $scheduleToday = $today->isSaturday() ? 'weekend' : 'weekday';

        $absentToday = Enrollment::where('status', 'active')
            ->whereNotIn('student_id', $loggedStudentIds)
            ->whereHas('course', fn ($query) => $query->where('schedule', $scheduleToday))
            ->with(['student', 'course'])
            ->get()
            ->unique('student_id')
            ->values();

        return [$presentToday, $absentToday];
    }
}
