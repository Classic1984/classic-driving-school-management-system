<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Mail\StudentReceiptMail;
use App\Models\ActivityLog;
use App\Models\CorporateInvoiceSetting;
use App\Models\Course;
use App\Models\DiscountRequest;
use App\Models\Instructor;
use App\Models\Payment;
use App\Models\Service;
use App\Models\Student;
use App\Models\Vehicle;
use App\Services\AdditionalOfferService;
use App\Services\EnrollmentService;
use App\Services\StudentChargeResolver;
use App\Services\TermiiSmsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|RedirectResponse
    {
        // filled(), not a truthy check on the value itself - "0" is a
        // legitimate (if unusual) search term but PHP treats the string
        // "0" as falsy, which would otherwise silently skip every filter
        // below and return the full unfiltered listing.
        $search = $request->query('search');
        $hasSearch = $request->filled('search');

        // A receipt number (e.g. "CDS-RC-2026-00038") identifies a payment,
        // not a student directly - take staff straight to that receipt
        // rather than running it through the student search below, where
        // it would never match anything. Gated on the search actually
        // containing "RC" so it can't collide with a plain numeric
        // student_id_number search (e.g. "00001") that shares the same
        // zero-padded suffix as an unrelated payment's receipt number.
        if ($hasSearch && stripos($search, 'RC') !== false) {
            $matchingPayments = Payment::where('receipt_number', 'like', "%{$search}%")->get();

            if ($matchingPayments->count() === 1) {
                return Redirect::route('payments.receipt', $matchingPayments->first());
            }
        }

        $query = Student::with(['courses', 'user', 'corporateCompany.invoices']);

        // A walk-in who only ever registered for a flat catalog service
        // (Driver's License Processing, Learner's Permit, Online
        // Certificate, School Certificate) - and never enrolled in a
        // driving course - belongs with the other paying customers in that
        // same boat, not mixed in here with people who actually registered
        // for driver training. They're still a real Student row (for
        // historical/legacy reasons - see
        // App\Console\Commands\MigrateWalkInServiceApplicants), so they
        // stay reachable through the dedicated "walkin" filter below rather
        // than disappearing from the system entirely. A student who trains
        // AND also bought one of these services still belongs here, since
        // they're enrolled in a course either way.
        if ($request->query('enrollment') !== 'walkin') {
            $query->whereHas('courses');
        }

        if ($hasSearch) {
            // A multi-word search (e.g. "Saloo Rhema Lessi") is almost
            // always a name lookup - matching each word independently
            // against the name column, rather than requiring the exact
            // typed phrase to appear verbatim, still finds the student if
            // their name is stored in a different word order, with an
            // extra middle name between the words typed, or with
            // different spacing. A single-word search behaves exactly as
            // before.
            $searchWords = collect(preg_split('/\s+/', trim($search)))->filter()->values();

            $query->where(function ($inner) use ($search, $searchWords) {
                $inner->where(function ($nameQuery) use ($searchWords) {
                    foreach ($searchWords as $word) {
                        $nameQuery->where('name', 'like', "%{$word}%");
                    }
                })
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('student_id_number', 'like', "%{$search}%");

                // Only treat the search as a phone number attempt if it's
                // actually shaped like one (digits plus typical phone
                // punctuation, nothing else) - otherwise an unrelated search
                // string that merely happens to contain a run of digits
                // (e.g. "hello2024world") could substring-match someone's
                // phone number and wrongly redirect to a completely
                // different student.
                if (preg_match('/^[0-9+\-\s()]+$/', trim($search))) {
                    // A phone number typed with spaces, dashes, or a "+234"
                    // country code won't substring-match the digits-only
                    // value that was actually stored - compare stripped
                    // digits on both sides instead, in both the local
                    // "0..." and international "234..." prefix forms,
                    // reusing the same normalizer the SMS/OTP login flow
                    // already relies on for this exact purpose.
                    $digits = preg_replace('/\D/', '', $search);
                    $normalized = app(TermiiSmsService::class)->normalize($search);
                    $local = $normalized ? '0'.substr($normalized, 3) : null;

                    $strippedPhone = "REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '+', '')";
                    $inner->orWhereRaw("{$strippedPhone} LIKE ?", ["%{$digits}%"]);

                    if ($normalized) {
                        $inner->orWhereRaw("{$strippedPhone} LIKE ?", ["%{$normalized}%"]);
                    }

                    if ($local) {
                        $inner->orWhereRaw("{$strippedPhone} LIKE ?", ["%{$local}%"]);
                    }
                }
            });
        }

        $this->applyStudentFilters($query, $request);

        // "walkin" backs the dashboard's "Walk-in Services Only" card - a
        // student who never enrolled in a course, only ever billed for a
        // flat service like Learner's Permit or Driver's License Processing.
        // That view shows which service(s) each student took instead of
        // course-shaped columns that don't mean anything for them, so it
        // needs studentServices eager loaded (with the allocations/payment
        // chain amountPaid() walks) that the default listing doesn't.
        if ($request->query('enrollment') === 'walkin') {
            $query->whereDoesntHave('courses')
                ->with('studentServices.service', 'studentServices.allocations.payment');
        }

        $students = $query->latest()->paginate(10)->appends($request->query());

        // A search that narrows down to exactly one student means that's
        // who staff were actually looking for - take them straight to that
        // student's own profile instead of a one-row list.
        if ($hasSearch && $students->total() === 1) {
            return Redirect::route('students.show', $students->first());
        }

        $courses = Course::orderBy('name')->get();

        $statsScope = fn () => $request->query('enrollment') === 'walkin'
            ? Student::whereDoesntHave('courses')
            : Student::whereHas('courses');
        $totalStudents = $statsScope()->count();
        $activeStudents = $statsScope()->where('status', 'active')->count();
        $inactiveStudents = $statsScope()->where('status', 'withdrawn')->count();
        $completedStudents = $statsScope()->where('status', 'completed')->count();

        return view('students.index', compact('students', 'courses', 'totalStudents', 'activeStudents', 'inactiveStudents', 'completedStudents'));
    }

    /**
     * Apply the shared search/status/course/payment filters used by both
     * the index listing and the CSV/PDF exports, so the export always
     * reflects whatever the user currently has filtered on screen.
     */
    protected function applyStudentFilters(\Illuminate\Database\Eloquent\Builder $query, Request $request): void
    {
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($courseId = $request->query('course_id')) {
            $query->whereHas('courses', fn ($inner) => $inner->where('courses.id', $courseId));
        }

        if ($payment = $request->query('payment')) {
            if ($payment === 'locked') {
                $query->whereHas('courses', fn ($inner) => $inner->where('course_student.status', 'locked'));
            } elseif ($payment === 'clear') {
                $query->whereDoesntHave('courses', fn ($inner) => $inner->where('course_student.status', 'locked'));
            }
        }
    }

    /**
     * Export the currently filtered student listing as a CSV file.
     */
    public function export(Request $request): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $query = Student::with(['courses', 'user']);

        if ($request->query('enrollment') !== 'walkin') {
            $query->whereHas('courses');
        } else {
            $query->whereDoesntHave('courses');
        }

        $this->applyStudentFilters($query, $request);

        $students = $query->latest()->get();

        return response()->streamDownload(function () use ($students) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Student ID', 'Name', 'Email', 'Phone', 'Course', 'Status', 'Payment', 'App Access']);

            foreach ($students as $student) {
                $locked = $student->courses->contains(fn ($course) => $course->pivot->status === 'locked');

                fputcsv($handle, [
                    $student->student_id_number,
                    $student->name,
                    $student->email,
                    $student->phone,
                    $student->course_type,
                    $student->status,
                    $locked ? 'Locked' : 'Clear',
                    $student->hasAppAccess() ? ($student->user->pin_set_at ? 'Active' : 'Pending first login') : 'Not Enabled',
                ]);
            }

            fclose($handle);
        }, 'students.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * Export the currently filtered student listing as a PDF.
     */
    public function exportPdf(Request $request): Response
    {
        $query = Student::with(['courses', 'user']);

        if ($request->query('enrollment') !== 'walkin') {
            $query->whereHas('courses');
        } else {
            $query->whereDoesntHave('courses');
        }

        $this->applyStudentFilters($query, $request);

        $students = $query->latest()->get();

        $pdf = Pdf::loadView('students.pdf', compact('students'));

        return $pdf->download('students.pdf');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $courses = Course::orderBy('name')->get();
        $additionalOffers = Service::where('is_active', true)->orderBy('name')->get();

        return view('students.create', compact('courses', 'additionalOffers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request, EnrollmentService $enrollmentService, AdditionalOfferService $additionalOfferService): RedirectResponse
    {
        $data = $request->validated();
        unset(
            $data['photo'], $data['id_document'], $data['license_document'],
            $data['course_id'], $data['starts_double_period'], $data['amount_paid'], $data['payment_method'],
            $data['discount_choice'], $data['custom_discount_percentage'], $data['custom_discount_amount'],
            $data['discount_reason'], $data['discount_reason_note'],
            $data['service_ids'], $data['training_amount'], $data['service_amounts'],
        );

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('student-photos', 'public');
        }

        if ($request->hasFile('id_document')) {
            $data['id_document_path'] = $request->file('id_document')->store('student-documents', 'public');
        }

        if ($request->hasFile('license_document')) {
            $data['license_document_path'] = $request->file('license_document')->store('student-documents', 'public');
        }

        $student = Student::create($data);
        $discountPending = false;
        $serviceIds = $request->validated('service_ids') ?? [];

        if ($request->validated('course_id')) {
            $course = Course::findOrFail($request->validated('course_id'));
            $hasOffers = ! empty($serviceIds);

            $enrollment = $enrollmentService->enroll($student, $course, $request->user(), $student->enrollment_date, [
                'starts_double_period' => $request->boolean('starts_double_period'),
                'discount_choice' => $request->validated('discount_choice'),
                'custom_discount_percentage' => $request->validated('custom_discount_percentage'),
                'custom_discount_amount' => $request->validated('custom_discount_amount'),
                'discount_reason' => $request->validated('discount_reason'),
                'discount_reason_note' => $request->validated('discount_reason_note'),
                // Once Additional Offers are ticked, any initial payment is
                // recorded afterward as one allocation spanning Training and
                // the offers together, instead of enroll()'s own
                // training-only Payment - so it's left out of enroll() here.
                'amount_paid' => $hasOffers ? null : $request->validated('amount_paid'),
                'payment_method' => $hasOffers ? null : $request->validated('payment_method'),
            ]);

            $discountPending = DiscountRequest::where('student_id', $student->id)
                ->where('course_id', $course->id)
                ->where('status', 'pending')
                ->exists();

            if ($hasOffers) {
                $additionalOfferService->chargeAndAllocate(
                    $student,
                    $enrollment,
                    $serviceIds,
                    $request->validated('service_amounts') ?? [],
                    $request->validated('training_amount') ? (float) $request->validated('training_amount') : null,
                    $request->validated('payment_method'),
                    $request->user(),
                    $student->enrollment_date,
                );
            }
        } elseif (! empty($serviceIds)) {
            // A walk-in registration for catalog services only (a
            // Learner's Permit, Driver's Licence Processing, a
            // Certificate) - no course, so no enrollment to allocate a
            // Training charge against.
            $additionalOfferService->chargeAndAllocate(
                $student,
                null,
                $serviceIds,
                $request->validated('service_amounts') ?? [],
                null,
                $request->validated('payment_method'),
                $request->user(),
                $student->enrollment_date,
            );
        }

        ActivityLog::record("Registered student {$student->name}");

        $payment = Payment::where('student_id', $student->id)->latest()->first();

        if ($payment !== null) {
            $this->sendWelcomeReceipt($student, $payment);
        }

        return Redirect::route('students.show', $student)
            ->with('status', $discountPending ? 'student-created-discount-pending' : 'student-created');
    }

    /**
     * Email the student a thank-you note with their official receipt
     * attached, for the initial payment (if any) recorded as part of
     * their registration. A student with no email-deliverable payment
     * provider configured, or any other mail failure, must not stop
     * registration from succeeding - this is a nice-to-have on top of it,
     * not part of the registration itself.
     */
    protected function sendWelcomeReceipt(Student $student, Payment $payment): void
    {
        try {
            $settings = CorporateInvoiceSetting::current();

            $pdfContent = Pdf::loadView('payments.receipt-pdf', [
                ...$payment->receiptData(),
                'settings' => $settings,
                'logoDataUri' => CorporateInvoiceSetting::logoDataUri(),
                'signatureDataUri' => $settings->signatureDataUri(),
            ])->setPaper('a5')->output();

            Mail::to($student->email)->send(new StudentReceiptMail($student, $payment, $pdfContent));
        } catch (\Throwable $e) {
            Log::warning("Failed to send welcome receipt email to student {$student->id}: {$e->getMessage()}");
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student): View
    {
        $student->load([
            'courses',
            'corporateCompany.invoices',
            'payments' => fn ($query) => $query->with(['recordedBy', 'allocations.enrollment.course', 'allocations.studentService.service'])->latest('payment_date'),
            'certificates' => fn ($query) => $query->with('course')->latest('issue_date'),
            'attendances' => fn ($query) => $query->with(['course', 'instructor', 'vehicle'])->latest('date'),
            'studentServices' => fn ($query) => $query->with('service'),
        ]);
        $instructors = Instructor::orderBy('name')->get();
        $vehicles = Vehicle::where('status', 'active')->orderBy('name')->get();
        $chargedServiceIds = $student->studentServices->pluck('service_id');
        $availableServices = Service::where('is_active', true)->whereNotIn('id', $chargedServiceIds)->orderBy('name')->get();
        $financialOverview = StudentChargeResolver::allCharges($student);
        $theoryProgress = $student->theoryProgress();

        // The Activity Log has no student_id column - every entry is a
        // free-text sentence (see ActivityLog::record() call sites) - so
        // this is a best-effort "did this student's name appear in a
        // logged action" filter, Director-only to match the Activity Log
        // page's own access policy.
        $studentActivityLogs = auth()->user()?->isDirector()
            ? ActivityLog::where('description', 'like', '%'.$student->name.'%')->with('user')->latest()->limit(50)->get()
            : collect();

        return view('students.show', compact('student', 'instructors', 'vehicles', 'availableServices', 'financialOverview', 'theoryProgress', 'studentActivityLogs'));
    }

    /**
     * A single printable/downloadable document combining everything this
     * student's profile page already shows about their finances - fees,
     * discounts, outstanding balance, and full payment history - for a
     * Director to hand to the student or file for records. Director-only,
     * same as every other money document (Finance Summary, Payment
     * Reports) this mirrors.
     */
    public function statementPdf(Student $student): Response
    {
        $student->load([
            'courses',
            'payments' => fn ($query) => $query->with(['recordedBy', 'allocations.enrollment.course', 'allocations.studentService.service'])->latest('payment_date'),
            'studentServices.service',
        ]);
        $financialOverview = StudentChargeResolver::allCharges($student);

        $pdf = Pdf::loadView('students.statement-pdf', compact('student', 'financialOverview'));

        return $pdf->download("{$student->name}-statement.pdf");
    }

    /**
     * The printable scan code card: a QR code of this student's training
     * check-in link, handed to them at registration (and reprinted any
     * time after) so they can log their own training by having it
     * scanned, instead of staff finding them in the Student Login
     * Training list and filling the form by hand every day.
     */
    public function scanCard(Student $student): View
    {
        return view('students.scan-card', compact('student'));
    }

    /**
     * The same scan code card as a downloadable PDF, for printing outside
     * the browser's own print dialog.
     */
    public function scanCardPdf(Student $student): Response
    {
        // A wallet-card-sized page (4in x 2.5in, close to a standard ID
        // card) instead of dompdf's full-A4 default, so the printed card
        // is actually pocket-sized rather than a mostly-blank A4 sheet.
        $pdf = Pdf::loadView('students.scan-card-pdf', compact('student'))->setPaper([0, 0, 288, 180]);

        return $pdf->download("{$student->name}-scan-code.pdf");
    }

    /**
     * Rotate a student's scan code token - e.g. a lost or damaged printed
     * card. Director-only: this silently invalidates whatever code is
     * currently printed and in the student's hands.
     */
    public function regenerateScanToken(Student $student): RedirectResponse
    {
        $student->forceFill(['training_scan_token' => Str::random(40)])->save();

        ActivityLog::record("Regenerated the training scan code for {$student->name}");

        return Redirect::back()->with('status', 'scan-code-regenerated');
    }

    /**
     * A training-only view of this student for the day-to-day Student Login
     * Training workflow: their login history and the quick-log form,
     * without any payment/balance/fee details.
     */
    public function trainingRecord(Student $student): View
    {
        $student->load(['courses', 'attendances' => fn ($query) => $query->with(['instructor', 'vehicle', 'loggedBy'])->latest('date')]);
        $instructors = Instructor::orderBy('name')->get();
        $vehicles = Vehicle::where('status', 'active')->orderBy('name')->get();

        return view('students.training-record', compact('student', 'instructors', 'vehicles'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student): View
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Fields whose changes are individually written to the activity log
     * (with an old → new value) when a Director edits an already
     * registered student. A subset of DIRECTOR_ONLY_FIELDS - the ones
     * granular enough, and important enough, for a readable audit trail.
     *
     * @var list<string>
     */
    protected const DIRECTOR_LOCKED_FIELDS = ['name', 'date_of_birth', 'phone'];

    /**
     * Fields that can only be changed by a Director once a student is
     * already registered. Changing any of them - especially the training
     * program, handled separately via course enrollment - has downstream
     * effects on training duration, payments, and certificates, so a
     * non-Director's attempt to change them is silently discarded here
     * regardless of what the request contains. A non-Director instead
     * submits a correction request, which notifies every Director.
     * Photo/ID/licence document uploads are exempt - re-attaching a file
     * isn't a data edit in this sense. Hidden/disabled inputs on the edit
     * form back this up, but this is the real enforcement.
     *
     * @var list<string>
     */
    protected const DIRECTOR_ONLY_FIELDS = [
        'name', 'date_of_birth', 'phone',
        'email', 'address', 'mother_maiden_name', 'sex',
        'blood_group', 'height',
        'state_of_origin', 'local_government_area', 'occupation',
        'course_type', 'vehicle_class', 'license_number',
        'has_driving_experience', 'wears_glasses',
        'referral_source', 'referral_source_other',
        'next_of_kin_name', 'next_of_kin_address', 'next_of_kin_phone', 'next_of_kin_email',
        'enrollment_date', 'status',
    ];

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $data = $request->validated();
        unset($data['photo'], $data['id_document'], $data['license_document']);

        if ($request->hasFile('photo')) {
            if ($student->photo_path) {
                Storage::disk('public')->delete($student->photo_path);
            }

            $data['photo_path'] = $request->file('photo')->store('student-photos', 'public');
        }

        if ($request->hasFile('id_document')) {
            if ($student->id_document_path) {
                Storage::disk('public')->delete($student->id_document_path);
            }

            $data['id_document_path'] = $request->file('id_document')->store('student-documents', 'public');
        }

        if ($request->hasFile('license_document')) {
            if ($student->license_document_path) {
                Storage::disk('public')->delete($student->license_document_path);
            }

            $data['license_document_path'] = $request->file('license_document')->store('student-documents', 'public');
        }

        $isDirector = $request->user()->isDirector();
        $originalValues = $student->only(self::DIRECTOR_LOCKED_FIELDS);

        if (! $isDirector) {
            foreach (self::DIRECTOR_ONLY_FIELDS as $field) {
                unset($data[$field]);
            }
        }

        $student->update($data);

        if ($isDirector) {
            foreach (self::DIRECTOR_LOCKED_FIELDS as $field) {
                $old = $field === 'date_of_birth' ? optional($originalValues[$field])->format('Y-m-d') : $originalValues[$field];
                $new = $field === 'date_of_birth' ? optional($student->date_of_birth)->format('Y-m-d') : $student->{$field};

                if ($old !== $new) {
                    $label = match ($field) {
                        'date_of_birth' => 'Date of Birth',
                        default => ucfirst($field),
                    };

                    ActivityLog::record("Changed {$student->name}'s {$label}: {$old} → {$new}");
                }
            }
        }

        ActivityLog::record("Updated student {$student->name}");

        return Redirect::route('students.index')->with('status', 'student-updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student): RedirectResponse
    {
        if ($student->photo_path) {
            Storage::disk('public')->delete($student->photo_path);
        }

        if ($student->id_document_path) {
            Storage::disk('public')->delete($student->id_document_path);
        }

        if ($student->license_document_path) {
            Storage::disk('public')->delete($student->license_document_path);
        }

        $name = $student->name;

        // If this student still has app access, their login account is
        // deleted along with them - otherwise it's left pointing at a
        // deleted student, and their next visit to the student portal
        // crashes rather than failing gracefully.
        if ($student->hasAppAccess()) {
            $student->user->delete();
        }

        $student->delete();

        ActivityLog::record("Deleted student {$name}");

        return Redirect::route('students.index')->with('status', 'student-deleted');
    }
}
