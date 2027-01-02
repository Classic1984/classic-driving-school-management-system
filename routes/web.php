<?php

use App\Http\Controllers\AbsenceReportController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ApprovalCentreController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\AssessmentRequestController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\TwoFactorAuthenticationController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\BankReconciliationController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CertificateFeedbackController;
use App\Http\Controllers\CertificateReportController;
use App\Http\Controllers\CertificateVerificationController;
use App\Http\Controllers\CorporateCompanyController;
use App\Http\Controllers\CorporateCompanyDriverController;
use App\Http\Controllers\CorporateInvoiceController;
use App\Http\Controllers\CorporateInvoiceSettingController;
use App\Http\Controllers\CorporatePaymentController;
use App\Http\Controllers\CorporateQuotationController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeskStationController;
use App\Http\Controllers\DeskStationPingController;
use App\Http\Controllers\DiscountRequestController;
use App\Http\Controllers\EnrolledTraineeController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\EnrollmentUpgradeRequestController;
use App\Http\Controllers\ExpenseApprovalController;
use App\Http\Controllers\ExpenseBudgetController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\FinancialStatementController;
use App\Http\Controllers\FrontDeskCheckInController;
use App\Http\Controllers\GeneralLedgerController;
use App\Http\Controllers\InstructorAccessController;
use App\Http\Controllers\InstructorActivityReportController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\LeadConversionReportController;
use App\Http\Controllers\MessageLogController;
use App\Http\Controllers\PaymentAllocationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentCorrectionController;
use App\Http\Controllers\PaymentReportController;
use App\Http\Controllers\PaymentReversalController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PaystackWebhookController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicLeadController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\ReferralSourceReportController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\ServiceApplicantController;
use App\Http\Controllers\ServiceApplicationController;
use App\Http\Controllers\ServiceCompletionReportController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceManagementDashboardController;
use App\Http\Controllers\SmartAccountTransferController;
use App\Http\Controllers\SmartAllocationSettingController;
use App\Http\Controllers\SmartFinanceController;
use App\Http\Controllers\StudentAccessController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentCorrectionRequestController;
use App\Http\Controllers\StudentRegistrationReportController;
use App\Http\Controllers\StudentServiceController;
use App\Http\Controllers\TheoryClassAttendanceController;
use App\Http\Controllers\TheoryClassCancellationController;
use App\Http\Controllers\TheoryClassController;
use App\Http\Controllers\TrainingCheckInController;
use App\Http\Controllers\TrainingProgressController;
use App\Http\Controllers\TrainingReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use App\Models\Expense;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public certificate verification - what a certificate's QR code links to.
// No auth: anyone with the certificate number (or the QR code) can confirm
// it's genuine against the database, rather than just trusting printed text.
Route::get('/verify/{certificateNumber}', [CertificateVerificationController::class, 'show'])
    ->name('certificates.verify');

// Public booking-inquiry capture for the marketing site
// (classicdriving.com.ng) - no auth, cross-origin, rate-limited.
Route::post('/public/leads', [PublicLeadController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('public-leads.store');

// Paystack calls this server-to-server when an online booking deposit
// succeeds - no browser, no session, verified by HMAC signature instead.
Route::post('/public/payments/paystack/webhook', [PaystackWebhookController::class, 'handle'])
    ->name('public-payments.paystack-webhook');

// The on-site desk-monitoring agent calls this every so often from each
// camera's PC to report whether that desk currently has someone at it -
// no browser, no session, authenticated by the station's own token in
// the URL instead of a login.
Route::post('/public/desk-stations/{token}/ping', [DeskStationPingController::class, 'update'])
    ->middleware('throttle:60,1')
    ->name('public-desk-stations.ping');

// What a student's printed scan code actually links to - a plain GET, so
// any QR scanner or phone camera that follows it logs today's training,
// no login or app required. Authenticated by the token itself, the same
// pattern as the certificate verification link above.
Route::get('/public/training-check-in/{token}', [TrainingCheckInController::class, 'show'])
    ->middleware('throttle:30,1')
    ->name('public-training.check-in');

// What a certificate's "Send Survey" link leads to - no login, no
// session, authenticated by the feedback row's own token in the URL
// instead of a login, the same pattern as the training check-in link
// above.
Route::get('/public/certificate-feedback/{token}', [CertificateFeedbackController::class, 'show'])
    ->middleware('throttle:30,1')
    ->name('public-certificate-feedback.show');
Route::post('/public/certificate-feedback/{token}', [CertificateFeedbackController::class, 'store'])
    ->middleware('throttle:30,1')
    ->name('public-certificate-feedback.store');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'not-instructor', 'not-student'])
    ->name('dashboard');

// Push subscription management is deliberately open to every authenticated
// role - staff, instructor, and student alike each have their own
// dashboard and their own reason to want notifications - so this sits
// outside the not-instructor/not-student staff-only group below.
Route::middleware('auth')->group(function () {
    Route::post('push-subscriptions', [PushSubscriptionController::class, 'store'])->name('push-subscriptions.store');
    Route::delete('push-subscriptions', [PushSubscriptionController::class, 'destroy'])->name('push-subscriptions.destroy');
    Route::post('push-subscriptions/test', [PushSubscriptionController::class, 'test'])->name('push-subscriptions.test');
});

Route::middleware(['auth', 'not-instructor', 'not-student'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Two factor authentication is available to any user as an opt-in
    // security feature, managed from the card on their Profile page. It
    // is not required to log in.
    Route::post('two-factor-authentication', [TwoFactorAuthenticationController::class, 'store'])->name('two-factor.enable');
    Route::post('two-factor-authentication/confirm', [TwoFactorAuthenticationController::class, 'confirm'])->name('two-factor.confirm');
    Route::post('two-factor-authentication/recovery-codes', [TwoFactorAuthenticationController::class, 'regenerateRecoveryCodes'])->name('two-factor.recovery-codes');
    Route::delete('two-factor-authentication', [TwoFactorAuthenticationController::class, 'destroy'])->name('two-factor.disable');

    // Registered before the public index/show routes below: Route::resource() normally
    // orders "create" ahead of "show" so that "courses/create" isn't swallowed by the
    // "courses/{course}" pattern. Splitting the resource across groups must preserve
    // that ordering, so these restricted "create" routes have to come first here.
    Route::middleware('course-manager')->group(function () {
        Route::resource('courses', CourseController::class)->except(['index', 'show', 'destroy']);
        Route::resource('instructors', InstructorController::class)->except(['index', 'show', 'destroy']);
        Route::post('instructors/{instructor}/access', [InstructorAccessController::class, 'store'])->name('instructors.access.store');
        Route::delete('instructors/{instructor}/access', [InstructorAccessController::class, 'destroy'])->name('instructors.access.destroy');
        Route::post('instructors/{instructor}/access/resend', [InstructorAccessController::class, 'resend'])->name('instructors.access.resend');
        Route::post('students/{student}/access', [StudentAccessController::class, 'store'])->name('students.access.store');
        Route::delete('students/{student}/access', [StudentAccessController::class, 'destroy'])->name('students.access.destroy');
        Route::post('students/{student}/access/resend', [StudentAccessController::class, 'resend'])->name('students.access.resend');
        Route::resource('vehicles', VehicleController::class)->except(['index', 'show', 'destroy']);
        Route::resource('attendances', AttendanceController::class)->except(['index', 'show', 'destroy']);
        Route::post('theory-classes/create-today', [TheoryClassController::class, 'createToday'])->name('theory-classes.create-today');
        Route::patch('theory-classes/{theoryClass}', [TheoryClassController::class, 'update'])->name('theory-classes.update');
        Route::post('theory-classes/{theoryClass}/attendances', [TheoryClassAttendanceController::class, 'store'])->name('theory-classes.attendances.store');
        Route::post('enrollments/{enrollment}/assessment', [AssessmentController::class, 'store'])->name('enrollments.assessment.store');
    });

    Route::middleware('admin')->group(function () {
        Route::delete('courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
        Route::delete('instructors/{instructor}', [InstructorController::class, 'destroy'])->name('instructors.destroy');
        Route::delete('vehicles/{vehicle}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');
        Route::delete('students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
        Route::delete('attendances/{attendance}', [AttendanceController::class, 'destroy'])->name('attendances.destroy');
        Route::delete('theory-classes/{theoryClass}', [TheoryClassController::class, 'destroy'])->name('theory-classes.destroy');
        Route::delete('payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
        Route::get('payments/{payment}/reverse', [PaymentReversalController::class, 'create'])->name('payments.reverse.create');
        Route::post('payments/{payment}/reverse', [PaymentReversalController::class, 'store'])->name('payments.reverse.store');
        Route::delete('certificates/{certificate}', [CertificateController::class, 'destroy'])->name('certificates.destroy');
    });

    // Finance is hidden from Admin and Secretary alike. An Accountant
    // shares one slice of it below - recording expenses (their own
    // submission is pending until a Director approves it, see
    // ExpenseController::store()) and marking an approved one as paid.
    // Everything else, including editing/deleting an expense outright and
    // approving/rejecting a request, stays exclusively Director-only.
    // Registered ahead of the expense-manager group below so "budgets"
    // isn't swallowed by the {expense} show route's binding.
    Route::middleware('director')->group(function () {
        Route::get('expenses/budgets', [ExpenseBudgetController::class, 'index'])->name('expenses.budgets.index');
        Route::post('expenses/budgets', [ExpenseBudgetController::class, 'store'])->name('expenses.budgets.store');

        Route::get('expenses/categories', [ExpenseCategoryController::class, 'index'])->name('expenses.categories.index');
        Route::post('expenses/categories', [ExpenseCategoryController::class, 'store'])->name('expenses.categories.store');
        Route::patch('expenses/categories/{category}', [ExpenseCategoryController::class, 'update'])->name('expenses.categories.update');
        Route::patch('expenses/categories/{category}/toggle', [ExpenseCategoryController::class, 'toggle'])->name('expenses.categories.toggle');
    });

    Route::middleware('expense-manager')->group(function () {
        // Registered ahead of the resource route below so "last-updated"
        // isn't swallowed by the {expense} show route's binding.
        Route::get('expenses/last-updated', [ExpenseController::class, 'lastUpdated'])->name('expenses.last-updated');
        Route::resource('expenses', ExpenseController::class)->only(['index', 'create', 'store', 'show']);
        // Edit/update stay reachable by an Accountant too - restricted at
        // the controller/request level (Expense::isEditableBy()) to their
        // own still-unsubmitted draft; a Director may edit anything.
        Route::resource('expenses', ExpenseController::class)->only(['edit', 'update']);
        Route::patch('expenses/{expense}/pay', [ExpenseApprovalController::class, 'pay'])->name('expenses.pay');

        // Smart Finance's four account balances are viewable by the same
        // roles that can already see expense totals; only the allocation
        // percentages themselves (below, Director-only) control anything.
        Route::get('smart-finance', [SmartFinanceController::class, 'index'])->name('smart-finance.index');
        Route::get('smart-finance/{account}', [SmartFinanceController::class, 'show'])
            ->whereIn('account', array_keys(Expense::ACCOUNTS))
            ->name('smart-finance.show');
    });

    Route::middleware('director')->group(function () {
        Route::resource('expenses', ExpenseController::class)->only(['destroy']);
        Route::patch('expenses/{expense}/approve', [ExpenseApprovalController::class, 'approve'])->name('expenses.approve');
        Route::get('smart-finance/settings', [SmartAllocationSettingController::class, 'edit'])->name('smart-finance.settings.edit');
        Route::post('smart-finance/settings', [SmartAllocationSettingController::class, 'store'])->name('smart-finance.settings.store');
        Route::get('smart-finance/transfer', [SmartAccountTransferController::class, 'create'])->name('smart-finance.transfer.create');
        Route::post('smart-finance/transfer', [SmartAccountTransferController::class, 'store'])->name('smart-finance.transfer.store');
        Route::patch('expenses/{expense}/reject', [ExpenseApprovalController::class, 'reject'])->name('expenses.reject');
        Route::get('finance', [FinanceController::class, 'summary'])->name('finance.summary');
        Route::get('finance/export', [FinanceController::class, 'export'])->name('finance.export');
        Route::get('finance/export-pdf', [FinanceController::class, 'exportPdf'])->name('finance.export-pdf');
        Route::get('payment-reports', [PaymentReportController::class, 'index'])->name('payment-reports.index');
        Route::get('payment-reports/export', [PaymentReportController::class, 'export'])->name('payment-reports.export');
        Route::get('payment-reports/export-pdf', [PaymentReportController::class, 'exportPdf'])->name('payment-reports.export-pdf');
        // A derived double-entry record of every paid payment and paid
        // expense, each as a balanced debit/credit entry, plus the trial
        // balance those entries roll up into - not a separate system of
        // record, just a formal view onto what Finance Summary and
        // Payment Reports already show.
        Route::get('general-ledger', [GeneralLedgerController::class, 'index'])->name('general-ledger.index');
        Route::get('general-ledger/export', [GeneralLedgerController::class, 'export'])->name('general-ledger.export');
        Route::get('general-ledger/export-pdf', [GeneralLedgerController::class, 'exportPdf'])->name('general-ledger.export-pdf');
        // The Income Statement and Balance Sheet for a year - both built
        // entirely from the General Ledger, so there's nothing here to
        // keep in sync with it by hand.
        Route::get('financial-statements', [FinancialStatementController::class, 'index'])->name('financial-statements.index');
        Route::get('financial-statements/export', [FinancialStatementController::class, 'export'])->name('financial-statements.export');
        Route::get('financial-statements/export-pdf', [FinancialStatementController::class, 'exportPdf'])->name('financial-statements.export-pdf');
        // The salary roster, past payroll runs, and the two actions that
        // move money: generating a draft run (a snapshot, moves nothing)
        // and processing one (creates the actual paid Expense rows).
        Route::get('payroll', [PayrollController::class, 'index'])->name('payroll.index');
        Route::post('payroll/salaries', [PayrollController::class, 'updateSalary'])->name('payroll.salaries.update');
        Route::post('payroll/runs', [PayrollController::class, 'storeRun'])->name('payroll.runs.store');
        Route::get('payroll/runs/{payrollRun}', [PayrollController::class, 'showRun'])->name('payroll.runs.show');
        Route::post('payroll/runs/{payrollRun}/pay', [PayrollController::class, 'payRun'])->name('payroll.runs.pay');
        Route::get('payroll/runs/{payrollRun}/items/{payrollRunItem}/payslip', [PayrollController::class, 'payslipPdf'])->name('payroll.runs.payslip');
        // Matching the bank statement against the school's own paid
        // Payments and paid Expenses for a period - this never edits
        // either, it only documents what was checked against the bank.
        Route::get('bank-reconciliation', [BankReconciliationController::class, 'index'])->name('bank-reconciliation.index');
        Route::post('bank-reconciliation', [BankReconciliationController::class, 'store'])->name('bank-reconciliation.store');
        Route::get('bank-reconciliation/{bankReconciliation}', [BankReconciliationController::class, 'show'])->name('bank-reconciliation.show');
        Route::get('bank-reconciliation/{bankReconciliation}/report', [BankReconciliationController::class, 'downloadReport'])->name('bank-reconciliation.report');
        Route::post('bank-reconciliation/{bankReconciliation}/lines', [BankReconciliationController::class, 'storeLine'])->name('bank-reconciliation.lines.store');
        Route::post('bank-reconciliation/{bankReconciliation}/upload', [BankReconciliationController::class, 'uploadCsv'])->name('bank-reconciliation.upload');
        Route::post('bank-reconciliation/{bankReconciliation}/lines/{bankStatementLine}/match', [BankReconciliationController::class, 'matchLine'])->name('bank-reconciliation.lines.match');
        Route::post('bank-reconciliation/{bankReconciliation}/lines/{bankStatementLine}/unmatch', [BankReconciliationController::class, 'unmatchLine'])->name('bank-reconciliation.lines.unmatch');
        Route::post('bank-reconciliation/{bankReconciliation}/lines/{bankStatementLine}/ignore', [BankReconciliationController::class, 'ignoreLine'])->name('bank-reconciliation.lines.ignore');
        Route::delete('bank-reconciliation/{bankReconciliation}/lines/{bankStatementLine}', [BankReconciliationController::class, 'destroyLine'])->name('bank-reconciliation.lines.destroy');
        Route::post('bank-reconciliation/{bankReconciliation}/complete', [BankReconciliationController::class, 'complete'])->name('bank-reconciliation.complete');
        // A full per-student financial statement, the one money document
        // (fees, discounts, balance, payment history) a Director can hand
        // to a student or file - everything else on the student's own
        // profile page already shows this, just not as one printable
        // document.
        Route::get('students/{student}/statement', [StudentController::class, 'statementPdf'])->name('students.statement');
        // The full payment history/totals list (and its CSV export) is
        // Director-only; recording a new payment and viewing/printing one
        // specific receipt stay open to any staff role (see the general
        // routes below).
        Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('payments/export', [PaymentController::class, 'export'])->name('payments.export');
        // Aggregate revenue by marketing/referral channel - Director-only,
        // same as Payment Reports/Finance above.
        Route::get('referral-source-report', [ReferralSourceReportController::class, 'index'])->name('referral-source-report.index');
        Route::get('referral-source-report/export', [ReferralSourceReportController::class, 'export'])->name('referral-source-report.export');
        Route::get('referral-source-report/export-pdf', [ReferralSourceReportController::class, 'exportPdf'])->name('referral-source-report.export-pdf');
        Route::get('payments/{payment}/correct', [PaymentCorrectionController::class, 'edit'])->name('payments.correct.edit');
        Route::put('payments/{payment}/correct', [PaymentCorrectionController::class, 'update'])->name('payments.correct.update');
        // Rewriting an existing payment's amount/status/student/course
        // outright (as opposed to the audited Correct Allocation flow
        // above) is Director-only - it has no audit trail of its own.
        Route::get('payments/{payment}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
        Route::put('payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
        Route::get('enrollments/{enrollment}/reactivate', [EnrollmentController::class, 'showReactivateForm'])->name('enrollments.reactivate.create');
        Route::post('enrollments/{enrollment}/reactivate', [EnrollmentController::class, 'reactivate'])->name('enrollments.reactivate');
        Route::get('students/{student}/enroll', [EnrollmentController::class, 'create'])->name('students.enroll.create');
        Route::post('students/{student}/enroll', [EnrollmentController::class, 'store'])->name('students.enroll.store');
        Route::delete('enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])->name('enrollments.destroy');
        Route::delete('student-services/{studentService}', [StudentServiceController::class, 'destroy'])->name('student-services.destroy');
        Route::get('activity-log', [ActivityLogController::class, 'index'])->name('activity-log.index');
        Route::post('backups/send', [BackupController::class, 'send'])->name('backups.send');
        Route::get('message-log', [MessageLogController::class, 'index'])->name('message-log.index');
        Route::get('message-log/export', [MessageLogController::class, 'export'])->name('message-log.export');
        // Camera-monitored desks (front desk, secretary's office, ...) -
        // each station's on-site agent is the only thing that ever writes
        // to it, via the public ping route above; everything here is just
        // Director-facing management and the live status it reports.
        Route::get('desk-stations/status', [DeskStationController::class, 'status'])->name('desk-stations.status');
        Route::resource('desk-stations', DeskStationController::class)->only(['index', 'create', 'store', 'destroy']);
        Route::post('desk-stations/{deskStation}/regenerate-token', [DeskStationController::class, 'regenerateToken'])->name('desk-stations.regenerate-token');
        Route::post('reminders/{type}/send', [ReminderController::class, 'send'])
            ->whereIn('type', ['balance_reminder', 'theory_class_reminder', 'lead_follow_up', 'absence_check_in'])
            ->name('reminders.send');
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('services', ServiceController::class)->except(['show']);
        Route::resource('theory-class-cancellations', TheoryClassCancellationController::class)->only(['index', 'store', 'destroy']);

        // Unified inbox aggregating every pending approval type below into
        // one screen, so a Director doesn't have to visit each type's own
        // page to see what's waiting.
        Route::get('approvals', [ApprovalCentreController::class, 'index'])->name('approvals.index');

        // Resolving/rejecting correction requests is Director-only;
        // submitting one (below, outside this group) is open to any
        // authenticated user. The pending inbox itself lives at
        // approvals.index above, not a dedicated listing route.
        Route::patch('correction-requests/{correctionRequest}/resolve', [StudentCorrectionRequestController::class, 'resolve'])->name('student-correction-requests.resolve');
        Route::patch('correction-requests/{correctionRequest}/reject', [StudentCorrectionRequestController::class, 'reject'])->name('student-correction-requests.reject');

        // Approving/rejecting a pending discount request is Director-only,
        // same as correction requests above; raising one in the first
        // place happens inline during registration (open to any
        // authenticated role) rather than through a dedicated route.
        Route::patch('discount-requests/{discountRequest}/approve', [DiscountRequestController::class, 'approve'])->name('discount-requests.approve');
        Route::patch('discount-requests/{discountRequest}/reject', [DiscountRequestController::class, 'reject'])->name('discount-requests.reject');

        // Confirming/rejecting an instructor's assessment recommendation is
        // Director-only, same as the two request types above; submitting
        // one is instructor-only and lives in routes/instructor-auth.php.
        Route::patch('assessment-requests/{assessmentRequest}/approve', [AssessmentRequestController::class, 'approve'])->name('assessment-requests.approve');
        Route::patch('assessment-requests/{assessmentRequest}/reject', [AssessmentRequestController::class, 'reject'])->name('assessment-requests.reject');

        // Approving/rejecting a pending enrollment upgrade request is
        // Director-only, same as the request types above; requesting one
        // (or a Director's own direct upgrade) lives outside this group -
        // see enrollments.upgrade.*/enrollments.upgrade-tier.* below.
        Route::patch('enrollment-upgrade-requests/{enrollmentUpgradeRequest}/approve', [EnrollmentUpgradeRequestController::class, 'approve'])->name('enrollment-upgrade-requests.approve');
        Route::patch('enrollment-upgrade-requests/{enrollmentUpgradeRequest}/reject', [EnrollmentUpgradeRequestController::class, 'reject'])->name('enrollment-upgrade-requests.reject');

        // Corporate Invoicing - companies that pay to train their own
        // staff/drivers in bulk, billed separately from individual
        // students. Director-only, same as the rest of this group.
        Route::resource('corporate-companies', CorporateCompanyController::class);
        Route::post('corporate-companies/{corporateCompany}/drivers', [CorporateCompanyDriverController::class, 'store'])->name('corporate-companies.drivers.store');
        Route::delete('corporate-company-drivers/{corporateCompanyDriver}', [CorporateCompanyDriverController::class, 'destroy'])->name('corporate-company-drivers.destroy');
        Route::get('corporate-company-drivers/{corporateCompanyDriver}/enroll', [CorporateCompanyDriverController::class, 'enrollCreate'])->name('corporate-company-drivers.enroll-create');
        Route::post('corporate-company-drivers/{corporateCompanyDriver}/enroll', [CorporateCompanyDriverController::class, 'enrollStore'])->name('corporate-company-drivers.enroll-store');
        Route::get('corporate-invoice-settings', [CorporateInvoiceSettingController::class, 'edit'])->name('corporate-invoice-settings.edit');
        Route::put('corporate-invoice-settings', [CorporateInvoiceSettingController::class, 'update'])->name('corporate-invoice-settings.update');
        Route::resource('corporate-invoices', CorporateInvoiceController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
        Route::post('corporate-invoices/{corporateInvoice}/send', [CorporateInvoiceController::class, 'send'])->name('corporate-invoices.send');
        Route::post('corporate-invoices/{corporateInvoice}/cancel', [CorporateInvoiceController::class, 'cancel'])->name('corporate-invoices.cancel');
        Route::get('corporate-invoices/{corporateInvoice}/pdf', [CorporateInvoiceController::class, 'pdf'])->name('corporate-invoices.pdf');
        Route::post('corporate-invoices/{corporateInvoice}/email', [CorporateInvoiceController::class, 'email'])->name('corporate-invoices.email');
        Route::post('corporate-invoices/{corporateInvoice}/whatsapp', [CorporateInvoiceController::class, 'whatsapp'])->name('corporate-invoices.whatsapp');
        Route::post('corporate-invoices/{corporateInvoice}/payments', [CorporatePaymentController::class, 'store'])->name('corporate-invoices.payments.store');
        Route::get('corporate-payments/{corporatePayment}/receipt', [CorporatePaymentController::class, 'receipt'])->name('corporate-payments.receipt');
        Route::get('corporate-payments/{corporatePayment}/receipt/pdf', [CorporatePaymentController::class, 'receiptPdf'])->name('corporate-payments.receipt.pdf');
        Route::post('corporate-payments/{corporatePayment}/receipt/email', [CorporatePaymentController::class, 'receiptEmail'])->name('corporate-payments.receipt.email');
        Route::post('corporate-payments/{corporatePayment}/receipt/whatsapp', [CorporatePaymentController::class, 'receiptWhatsapp'])->name('corporate-payments.receipt.whatsapp');
        Route::resource('corporate-quotations', CorporateQuotationController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
        Route::post('corporate-quotations/{corporateQuotation}/send', [CorporateQuotationController::class, 'send'])->name('corporate-quotations.send');
        Route::post('corporate-quotations/{corporateQuotation}/convert', [CorporateQuotationController::class, 'convert'])->name('corporate-quotations.convert');
        Route::get('corporate-quotations/{corporateQuotation}/pdf', [CorporateQuotationController::class, 'pdf'])->name('corporate-quotations.pdf');
        Route::post('corporate-quotations/{corporateQuotation}/email', [CorporateQuotationController::class, 'email'])->name('corporate-quotations.email');
        Route::post('corporate-quotations/{corporateQuotation}/whatsapp', [CorporateQuotationController::class, 'whatsapp'])->name('corporate-quotations.whatsapp');

        // Rotating a student's scan code token - e.g. if a printed card is
        // lost or the code needs to stop working for some other reason.
        Route::post('students/{student}/scan-code/regenerate-token', [StudentController::class, 'regenerateScanToken'])->name('students.scan-code.regenerate-token');
    });

    Route::resource('leads', LeadController::class)->except(['show']);
    Route::get('enrolled-trainees', [EnrolledTraineeController::class, 'index'])->name('enrolled-trainees.index');
    Route::get('students/{student}/training-record', [StudentController::class, 'trainingRecord'])->name('students.training-record');
    // The printed scan code staff hand to a student at registration -
    // open to any staff role, same as recording a payment, since front
    // desk/Secretary is who actually prints it.
    Route::get('students/{student}/scan-code', [StudentController::class, 'scanCard'])->name('students.scan-code');
    Route::get('students/{student}/scan-code/pdf', [StudentController::class, 'scanCardPdf'])->name('students.scan-code.pdf');
    // The always-open "scan station" screen for a dedicated front-desk PC
    // wired to a USB scanner - open to any staff role, same reasoning as
    // the scan code itself above.
    Route::get('front-desk/check-in', [FrontDeskCheckInController::class, 'index'])->name('front-desk.check-in');
    Route::get('students/{student}/correction-requests/create', [StudentCorrectionRequestController::class, 'create'])->name('student-correction-requests.create');
    Route::post('students/{student}/correction-requests', [StudentCorrectionRequestController::class, 'store'])->name('student-correction-requests.store');

    // Open to any staff role, same as raising a discount or correction
    // request above - a Director's submission executes immediately, and
    // anyone else's is raised as a pending EnrollmentUpgradeRequest for a
    // Director to approve. See EnrollmentController::requestOrExecuteUpgrade().
    Route::get('enrollments/{enrollment}/upgrade', [EnrollmentController::class, 'showUpgradeForm'])->name('enrollments.upgrade.create');
    Route::post('enrollments/{enrollment}/upgrade', [EnrollmentController::class, 'upgrade'])->name('enrollments.upgrade.store');
    Route::get('enrollments/{enrollment}/upgrade-tier', [EnrollmentController::class, 'showTierUpgradeForm'])->name('enrollments.upgrade-tier.create');
    Route::post('enrollments/{enrollment}/upgrade-tier', [EnrollmentController::class, 'upgradeTier'])->name('enrollments.upgrade-tier.store');
    Route::post('students/{student}/services', [StudentServiceController::class, 'store'])->name('students.services.store');
    Route::patch('student-services/{studentService}/processing-status', [StudentServiceController::class, 'updateProcessingStatus'])->name('student-services.processing-status.update');

    // Driver's License, Learner's Permit, Online Certificate, and School
    // Certificate customers are not necessarily driving students - these
    // give each its own standalone section (a combined register-and-pay
    // form as the landing page, plus a separate applicant list), backed by
    // the same Service/StudentService records the Dashboard widgets
    // already use, rather than filing every paying customer under
    // Students. The landing route is the form (not the list) so staff can
    // register and charge someone in one action the moment they click
    // into the section.
    Route::get('driver-license', [ServiceApplicationController::class, 'driversLicenseIndex'])->name('driver-license.index');
    Route::post('driver-license', [ServiceApplicationController::class, 'driversLicenseStore'])->name('driver-license.store');
    Route::get('driver-license/applicants', [ServiceApplicationController::class, 'driversLicenseApplicants'])->name('driver-license.applicants');
    Route::get('learners-permit', [ServiceApplicationController::class, 'learnersPermitIndex'])->name('learners-permit.index');
    Route::post('learners-permit', [ServiceApplicationController::class, 'learnersPermitStore'])->name('learners-permit.store');
    Route::get('learners-permit/applicants', [ServiceApplicationController::class, 'learnersPermitApplicants'])->name('learners-permit.applicants');
    Route::get('online-certificate', [ServiceApplicationController::class, 'onlineCertificateIndex'])->name('online-certificate.index');
    Route::post('online-certificate', [ServiceApplicationController::class, 'onlineCertificateStore'])->name('online-certificate.store');
    Route::get('online-certificate/applicants', [ServiceApplicationController::class, 'onlineCertificateApplicants'])->name('online-certificate.applicants');
    Route::get('school-certificate', [ServiceApplicationController::class, 'schoolCertificateIndex'])->name('school-certificate.index');
    Route::post('school-certificate', [ServiceApplicationController::class, 'schoolCertificateStore'])->name('school-certificate.store');
    Route::get('school-certificate/applicants', [ServiceApplicationController::class, 'schoolCertificateApplicants'])->name('school-certificate.applicants');

    // The unified overview across every service above, plus the
    // standalone Service Applicant profile - see
    // ServiceManagementDashboardController and ServiceApplicantController.
    // The dashboard's summary tiles drill down into these: one applicant
    // list, one combined cross-category applications list.
    Route::get('service-management', [ServiceManagementDashboardController::class, 'index'])->name('service-management.index');
    Route::get('service-management/applications', [ServiceManagementDashboardController::class, 'applications'])->name('service-management.applications');
    Route::get('service-applicants', [ServiceApplicantController::class, 'index'])->name('service-applicants.index');
    Route::get('service-applicants/{serviceApplicant}', [ServiceApplicantController::class, 'show'])->name('service-applicants.show');
    Route::patch('service-applicants/{serviceApplicant}/applications/{serviceApplication}/status', [ServiceApplicantController::class, 'updateStatus'])->name('service-applicants.applications.status.update');

    Route::get('students/export', [StudentController::class, 'export'])->name('students.export');
    Route::get('students/export-pdf', [StudentController::class, 'exportPdf'])->name('students.export-pdf');
    Route::resource('students', StudentController::class)->except(['destroy']);
    Route::resource('courses', CourseController::class)->only(['index', 'show']);
    Route::resource('instructors', InstructorController::class)->only(['index', 'show']);
    Route::get('vehicles/export', [VehicleController::class, 'export'])->name('vehicles.export');
    Route::resource('vehicles', VehicleController::class)->only(['index', 'show']);
    Route::resource('attendances', AttendanceController::class)->only(['index', 'show']);
    Route::resource('theory-classes', TheoryClassController::class)->only(['index', 'show']);
    Route::get('training-progress', [TrainingProgressController::class, 'index'])->name('training-progress.index');
    Route::get('training-report', [TrainingReportController::class, 'index'])->name('training-report.index');
    Route::get('training-report/export', [TrainingReportController::class, 'export'])->name('training-report.export');
    Route::get('training-report/export-pdf', [TrainingReportController::class, 'exportPdf'])->name('training-report.export-pdf');
    Route::get('absence-report', [AbsenceReportController::class, 'index'])->name('absence-report.index');
    Route::get('absence-report/export', [AbsenceReportController::class, 'export'])->name('absence-report.export');
    Route::get('absence-report/export-pdf', [AbsenceReportController::class, 'exportPdf'])->name('absence-report.export-pdf');
    Route::get('student-registration-report', [StudentRegistrationReportController::class, 'index'])->name('student-registration-report.index');
    Route::get('student-registration-report/export', [StudentRegistrationReportController::class, 'export'])->name('student-registration-report.export');
    Route::get('student-registration-report/export-pdf', [StudentRegistrationReportController::class, 'exportPdf'])->name('student-registration-report.export-pdf');
    Route::get('certificate-report', [CertificateReportController::class, 'index'])->name('certificate-report.index');
    Route::get('certificate-report/export', [CertificateReportController::class, 'export'])->name('certificate-report.export');
    Route::get('certificate-report/export-pdf', [CertificateReportController::class, 'exportPdf'])->name('certificate-report.export-pdf');
    Route::get('instructor-activity-report', [InstructorActivityReportController::class, 'index'])->name('instructor-activity-report.index');
    Route::get('instructor-activity-report/export', [InstructorActivityReportController::class, 'export'])->name('instructor-activity-report.export');
    Route::get('instructor-activity-report/export-pdf', [InstructorActivityReportController::class, 'exportPdf'])->name('instructor-activity-report.export-pdf');
    Route::get('lead-conversion-report', [LeadConversionReportController::class, 'index'])->name('lead-conversion-report.index');
    Route::get('lead-conversion-report/export', [LeadConversionReportController::class, 'export'])->name('lead-conversion-report.export');
    Route::get('lead-conversion-report/export-pdf', [LeadConversionReportController::class, 'exportPdf'])->name('lead-conversion-report.export-pdf');
    Route::get('service-reports/{service}', [ServiceCompletionReportController::class, 'index'])->name('service-reports.index');
    Route::get('service-reports/{service}/export', [ServiceCompletionReportController::class, 'export'])->name('service-reports.export');
    Route::get('service-reports/{service}/export-pdf', [ServiceCompletionReportController::class, 'exportPdf'])->name('service-reports.export-pdf');
    // Registered before "payments/{payment}" below for the same reason as
    // the admin-only group above: "payments/create" and "payments/record"
    // would otherwise be swallowed by that wildcard route.
    Route::get('payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('payments/record', [PaymentAllocationController::class, 'create'])->name('payments.record.create');
    Route::post('payments/record', [PaymentAllocationController::class, 'store'])->name('payments.record.store');
    // Viewing one specific payment (and printing its receipt) stays open to
    // any staff role - the full "payments.index" list/history and its CSV
    // export are Director-only, registered in that group above.
    Route::get('payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::get('payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
    Route::get('payments/{payment}/receipt/pdf', [PaymentController::class, 'receiptPdf'])->name('payments.receipt.pdf');
    Route::get('students/{student}/combined-receipt', [PaymentController::class, 'combinedReceiptPdf'])->name('students.combined-receipt');
    Route::resource('certificates', CertificateController::class)->except(['destroy']);
    Route::post('certificates/{certificate}/whatsapp', [CertificateController::class, 'whatsapp'])->name('certificates.whatsapp');
    Route::post('certificates/{certificate}/whatsapp-link', [CertificateController::class, 'whatsappLink'])->name('certificates.whatsapp-link');
    Route::post('certificates/{certificate}/feedback-survey', [CertificateController::class, 'sendFeedbackSurvey'])->name('certificates.feedback-survey');
    Route::patch('enrollments/{enrollment}/complete', [EnrollmentController::class, 'complete'])->name('enrollments.complete');
});
require __DIR__.'/auth.php';
require __DIR__.'/instructor-auth.php';
require __DIR__.'/student-auth.php';
