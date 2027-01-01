<?php

namespace App\Models;

use Database\Factories\ExpenseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    /** @use HasFactory<ExpenseFactory> */
    use HasFactory;

    /**
     * The expense approval/payment lifecycle. A Director's own direct
     * entry skips straight to 'paid' (see store()/isPaidImmediately()) -
     * only an Accountant's submission actually passes through 'pending'
     * and 'approved' first.
     *
     * @var array<string, string>
     */
    public const STATUSES = [
        'draft' => 'Draft',
        'pending' => 'Pending Director Approval',
        'approved' => 'Approved — Awaiting Payment',
        'rejected' => 'Rejected',
        'paid' => 'Paid',
        'cancelled' => 'Cancelled',
    ];

    /**
     * The statuses a request has not yet committed any money under - a
     * Director can still delete one of these outright; an approved or
     * paid expense can't (see canBeDeleted()) because it already cleared
     * approval or actually left the business.
     *
     * @var list<string>
     */
    public const DELETABLE_STATUSES = ['draft', 'pending', 'rejected', 'cancelled'];

    /**
     * Fixed departments an expense can be charged against - a simple
     * list rather than a separate table, same treatment as CATEGORIES.
     *
     * @var array<string, string>
     */
    public const DEPARTMENTS = [
        'training' => 'Training',
        'administration' => 'Administration',
        'finance' => 'Finance',
        'fleet' => 'Vehicle Fleet',
        'marketing' => 'Marketing',
        'facilities' => 'Facilities',
        'hr' => 'Human Resources',
    ];

    /**
     * Fixed payment methods an expense can be settled by.
     *
     * @var array<string, string>
     */
    public const PAYMENT_METHODS = [
        'cash' => 'Cash',
        'bank_transfer' => 'Bank Transfer',
        'cheque' => 'Cheque',
        'card' => 'Card',
        'mobile_money' => 'Mobile Money',
    ];

    /**
     * The fixed set of expense categories the Director can record against.
     *
     * @var array<string, string>
     */
    public const CATEGORIES = [
        'fuel' => 'Fuel',
        'office_accessory' => 'Office Accessory',
        'salary' => 'Salary',
        'car_repair' => 'Car Repair',
        'car_bodywork' => 'Car Bodywork',
        'new_car' => 'New Car',
        'new_engine' => 'New Engine',
        'vehicle_insurance' => 'Vehicle Insurance',
        'vehicle_registration' => 'Vehicle Registration/Roadworthiness Renewal',
        'office_rent' => 'Office Rent',
        'electricity' => 'Electricity',
        'internet' => 'Internet',
        'office_tools_repair' => 'Office Tools Repair',
        'marketing' => 'Marketing/Advertising',
        'food' => 'Food',
        'clothes_shoes' => 'Clothes & Shoes',
        'house_materials' => 'House Materials',
        'kids' => 'Kids',
        'hospital' => 'Hospital',
        'laboratory' => 'Laboratory',
        'debt' => 'Debt',
        'dssp_payment' => 'DSSP Payment',
        'laundry' => 'Laundry',
        'perfume' => 'Perfume',
        'investment_saving' => 'Investment/Saving',
        'saving' => 'Saving',
        'investment_return' => 'Investment/Saving Return',
        'gift' => 'Gift',
        'miscellaneous' => 'Miscellaneous/Other',
    ];

    /**
     * Categories that represent money coming back in rather than going out -
     * an investment or saving maturing and returning. Unlike every other
     * category, these count toward income (see FinanceController) instead of
     * being subtracted as an expense.
     *
     * @var list<string>
     */
    public const INCOME_CATEGORIES = ['investment_return'];

    /**
     * The four Smart Finance accounts every expense draws from (or, for
     * an income category, tops back up) - see SmartFinanceService.
     *
     * @var array<string, string>
     */
    public const ACCOUNTS = [
        'operating' => 'Business Operating',
        'savings' => 'Savings',
        'projects' => 'Projects',
        'personal' => 'Personal',
    ];

    /**
     * Whether this entry is money coming back in (an investment/saving
     * return) rather than an outflow.
     */
    public function isIncome(): bool
    {
        return in_array($this->category, self::INCOME_CATEGORIES, true);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'reference_number',
        'category',
        'account',
        'amount',
        'expense_date',
        'description',
        'vendor',
        'payment_method',
        'department',
        'vehicle_id',
        'receipt_photo_path',
        'requested_by',
        'status',
        'resolved_by',
        'resolved_at',
        'rejection_reason',
        'budget_override_justification',
        'paid_at',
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
            'expense_date' => 'date:Y-m-d',
            'resolved_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    /**
     * Whether a Director can still delete this outright - once a request
     * is approved or paid it's either cleared for real money to move or
     * already has, so removing it needs a correction, not a deletion.
     */
    public function canBeDeleted(): bool
    {
        return in_array($this->status, self::DELETABLE_STATUSES, true);
    }

    /**
     * Whether the given user may edit this expense's own details
     * (distinct from the approve/reject/pay workflow actions) - a
     * Director can edit anything, but an Accountant only their own
     * still-unsubmitted draft.
     */
    public function isEditableBy(User $user): bool
    {
        if ($user->isDirector()) {
            return true;
        }

        return $this->isDraft() && $this->requested_by === $user->id;
    }

    /**
     * The next sequential "CDS-EXP-<year>-<6 digits>" reference for the
     * given year, continuing whatever sequence that year already has
     * rather than restarting mid-year.
     */
    public static function nextReferenceNumber(int $year): string
    {
        $count = self::where('reference_number', 'like', "CDS-EXP-{$year}-%")->count();

        return sprintf('CDS-EXP-%d-%06d', $year, $count + 1);
    }

    /**
     * Only a paid expense is a real outflow - a pending or approved one
     * hasn't actually left the business yet, and a rejected/cancelled one
     * never will. Every "how much have we spent" total should use this
     * scope instead of querying the table unfiltered.
     */
    public function scopePaid(Builder $query): Builder
    {
        return $query->where('status', 'paid');
    }
}
