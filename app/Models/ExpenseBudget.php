<?php

namespace App\Models;

use Database\Factories\ExpenseBudgetFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A Director-set monthly spending cap for one expense category. Usage
 * against it (usageFor()) is always computed live from the expenses
 * table, the same "derive, don't duplicate" approach as
 * GeneralLedgerService and SmartFinanceService - a budget row only ever
 * holds the cap itself, never a running total.
 */
class ExpenseBudget extends Model
{
    /** @use HasFactory<ExpenseBudgetFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category',
        'month',
        'year',
        'amount',
        'created_by',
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
            'month' => 'integer',
            'year' => 'integer',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * This category's budget usage for the given month, derived live from
     * the expenses table:
     *
     * - actual: already paid out (a real, settled outflow)
     * - committed: pending or approved but not yet paid (money that will
     *   leave once it clears, counted the same as spent so a Director
     *   sees the true exposure, not just what's been disbursed so far)
     * - available: the budget minus both of the above (can go negative)
     * - percentage: (actual + committed) / budget, 0 when no budget is
     *   set at all (a no-op - see ExpenseApprovalController, nothing is
     *   ever blocked until a Director has actually set a figure)
     * - level: 'ok' (<80%), 'warning' (80-99%), or 'over' (>=100%)
     *
     * @return array{budget: float, actual: float, committed: float, available: float, percentage: float, level: string}
     */
    public static function usageFor(string $category, int $month, int $year): array
    {
        $budget = (float) (self::where('category', $category)
            ->where('month', $month)
            ->where('year', $year)
            ->value('amount') ?? 0);

        $query = Expense::where('category', $category)
            ->whereYear('expense_date', $year)
            ->whereMonth('expense_date', $month);

        $actual = (float) (clone $query)->where('status', 'paid')->sum('amount');
        $committed = (float) (clone $query)->whereIn('status', ['pending', 'approved'])->sum('amount');

        $percentage = $budget > 0 ? round((($actual + $committed) / $budget) * 100, 1) : 0.0;

        $level = match (true) {
            $percentage >= 100 => 'over',
            $percentage >= 80 => 'warning',
            default => 'ok',
        };

        return [
            'budget' => $budget,
            'actual' => $actual,
            'committed' => $committed,
            'available' => round($budget - $actual - $committed, 2),
            'percentage' => $percentage,
            'level' => $level,
        ];
    }

    /**
     * Whether recording/approving another amount in this category this
     * month would push it to or past 100% of budget - the trigger for
     * requiring a Director's override justification (see
     * ExpenseApprovalController::approve()). Always false while no
     * budget has been set for that category/month, same no-op rule as
     * usageFor().
     */
    public static function wouldExceed(string $category, int $month, int $year, float $amount): bool
    {
        $usage = self::usageFor($category, $month, $year);

        if ($usage['budget'] <= 0) {
            return false;
        }

        return ($usage['actual'] + $usage['committed'] + $amount) >= $usage['budget'];
    }
}
