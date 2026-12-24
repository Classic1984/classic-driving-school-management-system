<?php

namespace App\Models;

use Database\Factories\ServiceApplicationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * One ServiceApplicant's request for a single service category - a
 * Driver's Licence, a Learner's Permit, an Online Certificate, or a
 * School Certificate. Independent of any course enrollment, and
 * independent of StudentService: an existing, already-enrolled Student
 * buying one of these same services still goes through StudentService
 * (see ServiceApplicationController), since that purchase legitimately
 * belongs on their student profile. This model exists specifically for
 * people who are not - or not yet - a driving-school student.
 */
class ServiceApplication extends Model
{
    /** @use HasFactory<ServiceApplicationFactory> */
    use HasFactory;

    /**
     * The four service categories this module covers. School Certificate
     * is defined here so the dashboard can show it (at zero) even before
     * its own registration flow is built.
     */
    public const CATEGORIES = [
        'drivers_license' => "Driver's Licence",
        'learners_permit' => "Learner's Permit",
        'online_certificate' => 'Online Certificate',
        'school_certificate' => 'School Certificate',
    ];

    /**
     * The reference-number prefix for each category, e.g. CDS-LIC-00001.
     */
    public const REFERENCE_PREFIXES = [
        'drivers_license' => 'LIC',
        'learners_permit' => 'LP',
        'online_certificate' => 'OC',
        'school_certificate' => 'SC',
    ];

    /**
     * Every stage a service application can be in, across every category.
     * Not every category uses every stage - see workflowFor().
     */
    public const STATUSES = [
        'new_application' => 'New Application',
        'payment_confirmed' => 'Payment Confirmed',
        'processing' => 'Processing',
        'awaiting_approval' => 'Awaiting External Approval',
        'completed' => 'Completed',
        'collected' => 'Collected or Delivered',
        'rejected' => 'Rejected or Cancelled',
    ];

    /**
     * The statuses a Driver's Licence (or, for now, any other category -
     * they share the same stages until a category needs its own) moves
     * through, in order. "Rejected" is always available as an off-ramp
     * and isn't part of the normal sequence.
     */
    public const DEFAULT_WORKFLOW = [
        'new_application',
        'payment_confirmed',
        'processing',
        'awaiting_approval',
        'completed',
        'collected',
    ];

    /**
     * The statuses that count as the application being finished, for
     * dashboard "completed" tallies.
     */
    public const TERMINAL_STATUSES = ['completed', 'collected'];

    /**
     * The attributes that are mass assignable. "reference" is deliberately
     * excluded - see booted() below.
     *
     * @var list<string>
     */
    protected $fillable = [
        'service_applicant_id',
        'category',
        'amount',
        'status',
        'application_date',
        'remarks',
        'registered_by',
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
            'application_date' => 'date:Y-m-d',
            'status_changed_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * reference is a permanent, system-assigned identifier derived from
     * the row's own auto-increment id (the same approach as
     * Student::student_id_number and Certificate::certificate_number) so
     * it's unique without a collision-check loop. A temporary placeholder
     * satisfies the column's NOT NULL + unique constraint for the moment
     * before the row has an id to derive from.
     */
    protected static function booted(): void
    {
        static::creating(function (ServiceApplication $application) {
            $application->reference = 'PENDING-'.Str::uuid();
        });

        static::created(function (ServiceApplication $application) {
            $application->forceFill([
                'reference' => sprintf(
                    'CDS-%s-%s',
                    self::REFERENCE_PREFIXES[$application->category],
                    str_pad((string) $application->id, 5, '0', STR_PAD_LEFT)
                ),
            ])->save();
        });
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(ServiceApplicant::class, 'service_applicant_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(ServiceApplicationPayment::class);
    }

    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    public function statusChangedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'status_changed_by');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category];
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status];
    }

    /**
     * The ordered stages this application's category moves through -
     * every category shares the same sequence today, but this is the
     * single place that would change if one ever needs its own (e.g. a
     * School Certificate's shorter "preparation -> issued" path).
     *
     * @return list<string>
     */
    public static function workflowFor(string $category): array
    {
        return self::DEFAULT_WORKFLOW;
    }

    public function amountPaid(): float
    {
        return (float) $this->payments->sum('amount');
    }

    public function balance(): float
    {
        return max(0, (float) $this->amount - $this->amountPaid());
    }

    /**
     * This application's payment status: unpaid, part_payment, or paid -
     * the same three-way split as StudentService::status().
     */
    public function paymentStatus(): string
    {
        if ($this->amountPaid() <= 0) {
            return 'unpaid';
        }

        return $this->balance() > 0 ? 'part_payment' : 'paid';
    }

    public function isTerminal(): bool
    {
        return in_array($this->status, self::TERMINAL_STATUSES, true) || $this->status === 'rejected';
    }

    /**
     * Move this application to a new status, recording who changed it and
     * when - Section 9 of the Service Applicants proposal requires both
     * to be tracked for every status change.
     */
    public function moveToStatus(string $status, User $user): void
    {
        $this->forceFill([
            'status' => $status,
            'status_changed_at' => now(),
            'status_changed_by' => $user->id,
            'completed_at' => in_array($status, self::TERMINAL_STATUSES, true) ? now() : $this->completed_at,
        ])->save();

        ActivityLog::record("Moved {$this->reference} ({$this->categoryLabel()}) to \"{$this->statusLabel()}\"", $user);
    }
}
