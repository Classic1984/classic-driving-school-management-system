<?php

namespace App\Models;

use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'student_id',
        'course_id',
        'amount',
        'payment_date',
        'payment_method',
        'status',
        'reference_number',
        'notes',
        'recorded_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'date:Y-m-d',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * The staff member who recorded this payment. Null for historical
     * payments recorded before this was tracked.
     */
    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * The individual charges (enrollment or flat service) this payment's
     * amount has been allocated across.
     */
    public function allocations(): HasMany
    {
        return $this->hasMany(PaymentAllocation::class);
    }

    /**
     * Every correction ever made to how this payment's amount is split
     * across its charges, most recent first.
     */
    public function corrections(): HasMany
    {
        return $this->hasMany(PaymentCorrectionLog::class)->latest();
    }

    /**
     * The reversal that voided this payment, if it's ever been reversed.
     */
    public function reversal(): HasOne
    {
        return $this->hasOne(PaymentReversal::class);
    }

    /**
     * A human-readable summary of what this payment paid for, e.g.
     * "Training — Beginner Course, Learner's Permit" - built from its
     * allocations so it's accurate whether this is a legacy single-course
     * payment or a multi-service one.
     */
    public function description(): string
    {
        $labels = $this->allocations->map(fn (PaymentAllocation $allocation) => $allocation->label());

        return $labels->isNotEmpty() ? $labels->implode(', ') : '—';
    }

    /**
     * The course this payment is most closely associated with, for
     * display purposes (e.g. the receipt's QR code) - the legacy
     * single-course payment's own course if set, otherwise the first
     * training allocation's enrolled course, otherwise the student's
     * most recently enrolled course. Null only for a student with no
     * enrollment at all (e.g. a payment purely for a flat service).
     */
    public function primaryCourse(): ?Course
    {
        if ($this->course !== null) {
            return $this->course;
        }

        $enrollment = $this->allocations
            ->first(fn (PaymentAllocation $allocation) => $allocation->enrollment !== null)
            ?->enrollment;

        if ($enrollment !== null) {
            return $enrollment->course;
        }

        return $this->student->courses()->latest('course_student.enrolled_at')->first();
    }

    /**
     * The instructor to show alongside this payment's program, e.g. on
     * the receipt's QR code - the first instructor assigned to its
     * primary course, since a course can have more than one.
     */
    public function primaryInstructor(): ?Instructor
    {
        return $this->primaryCourse()?->instructors->first();
    }

    /**
     * A plain-text summary of who this receipt belongs to and what
     * program/instructor it relates to - encoded directly into the
     * receipt's QR code so it can be read by scanning it, without needing
     * a lookup page or an internet connection.
     */
    public function qrCodeSummary(): string
    {
        $course = $this->primaryCourse();
        $instructor = $this->primaryInstructor();

        return implode("\n", array_filter([
            'Classic Driving School & Son Nigeria Limited',
            "Receipt No.: {$this->receipt_number}",
            "Name: {$this->student->name}",
            "Student ID: {$this->student->student_id_number}",
            $course ? "Program: {$course->name}" : null,
            $instructor ? "Instructor: {$instructor->name}" : null,
        ]));
    }

    /**
     * Everything a receipt for this payment needs - the relations the
     * receipt view reads, plus the outstanding balance on each distinct
     * charge this payment touched - shared by the printable web receipt,
     * its PDF download, and the welcome email sent at registration, so
     * all three always show the same figures.
     *
     * @return array{payment: self, balances: Collection<int, array{label: string, balance: float, due_date: ?Carbon}>}
     */
    public function receiptData(): array
    {
        $this->load(['student.courses', 'course.instructors', 'recordedBy', 'allocations.enrollment.course.instructors', 'allocations.studentService.service']);

        $balances = $this->allocations
            ->unique(fn (PaymentAllocation $allocation) => $allocation->chargeKey())
            ->map(fn (PaymentAllocation $allocation) => [
                'label' => $allocation->label(),
                'balance' => $allocation->chargeBalance(),
                'due_date' => $allocation->dueDate(),
            ]);

        return ['payment' => $this, 'balances' => $balances];
    }

    /**
     * The same per-charge balance info as receiptData()'s 'balances', but
     * for every distinct charge touched by any of the given payments - the
     * combined receipt can cover several payments from one visit that
     * funded different charges (a service, a training fee), so it needs
     * the union of what each payment's own receiptData() would show.
     *
     * @param  Collection<int, self>  $payments
     * @return Collection<int, array{label: string, balance: float, due_date: ?Carbon}>
     */
    public static function combinedBalances(Collection $payments): Collection
    {
        return $payments
            ->flatMap(fn (self $payment) => $payment->allocations)
            ->unique(fn (PaymentAllocation $allocation) => $allocation->chargeKey())
            ->map(fn (PaymentAllocation $allocation) => [
                'label' => $allocation->label(),
                'balance' => $allocation->chargeBalance(),
                'due_date' => $allocation->dueDate(),
            ])
            ->values();
    }

    /**
     * receipt_number is deliberately not fillable: it's a permanent,
     * system-assigned identifier derived from the row's own auto-increment
     * id (like Certificate::certificate_number), in the form
     * CDS-RC-{payment year}-{00001}. A temporary placeholder satisfies the
     * column's NOT NULL + unique constraint for the moment before the row
     * has an id to derive from.
     */
    protected static function booted(): void
    {
        static::creating(function (Payment $payment) {
            $payment->receipt_number = 'PENDING-'.Str::uuid();
        });

        static::created(function (Payment $payment) {
            $payment->forceFill([
                'receipt_number' => sprintf(
                    'CDS-RC-%s-%s',
                    $payment->payment_date->format('Y'),
                    str_pad((string) $payment->id, 5, '0', STR_PAD_LEFT)
                ),
            ])->save();
        });

        // Keeps the training PaymentAllocation ledger in sync with the
        // legacy single-course payment flow: whenever a payment is saved
        // (created, updated, its amount corrected, its course changed),
        // its matching enrollment - if any - gets a training allocation
        // reflecting the payment's current amount. This means
        // Enrollment::amountPaid()/balance() can read allocations only,
        // without every payment-creating code path (factories, seeders,
        // the controller) needing to know allocations exist. The multi-
        // service payment entry screen creates allocations directly
        // itself; this keeps the existing single-course flow behaviorally
        // unchanged alongside it.
        static::saved(function (Payment $payment) {
            $enrollment = Enrollment::where('student_id', $payment->student_id)
                ->where('course_id', $payment->course_id)
                ->first();

            if ($enrollment === null) {
                PaymentAllocation::where('payment_id', $payment->id)
                    ->where('allocation_type', 'training')
                    ->delete();

                return;
            }

            PaymentAllocation::updateOrCreate(
                ['payment_id' => $payment->id, 'allocation_type' => 'training'],
                ['enrollment_id' => $enrollment->id, 'amount' => $payment->amount]
            );
        });
    }
}
