<?php

namespace App\Services;

use App\Models\CorporatePayment;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\SmartAccountTransfer;
use App\Models\SmartAllocationSetting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

/**
 * Splits every confirmed payment the school receives across the four
 * Smart Finance accounts (Business Operating, Savings, Projects,
 * Personal) by whatever percentages the Director has configured, and
 * tracks each account's running balance against what's actually been
 * spent from it. Nothing here is a separate system of record - like
 * GeneralLedgerService, every figure is derived from Payments,
 * CorporatePayments and Expenses that already exist; a reversed/refunded
 * Payment already drops out of its source query, so it automatically
 * stops contributing to any balance here too.
 */
class SmartFinanceService
{
    /**
     * The given amount split across the four accounts, using whichever
     * setting was actually in effect on the given date - never today's
     * setting, so a later percentage change never reaches back and
     * silently recalculates how an old payment was allocated.
     *
     * @return array<string, float>
     */
    public static function allocationForAmount(float $amount, Carbon|string $date): array
    {
        $setting = SmartAllocationSetting::effectiveOn($date);

        $allocation = [];

        foreach (array_keys(Expense::ACCOUNTS) as $account) {
            $allocation[$account] = $setting === null ? 0.0 : round($amount * $setting->percentageFor($account) / 100, 2);
        }

        return $allocation;
    }

    /**
     * Each account's running position: everything ever allocated to it
     * minus everything ever spent from it. An income-category expense
     * (e.g. an investment/saving return) tops the account back up
     * instead of drawing it down - the same debit/credit reversal
     * GeneralLedgerService::expenseEntry() applies. A Director's transfer
     * between accounts (see SmartAccountTransfer) reduces the source
     * account the same way an expense would, and tops up the destination
     * the same way a return would - it's an internal reassignment, not
     * new income or a new outflow.
     *
     * Always the true all-time running total, regardless of what period
     * the Allocation Accounts list is being viewed under (see
     * periodActivity()) - this is what an expense's amount is actually
     * checked against, so it must never be scoped to a shorter window.
     *
     * @return array<string, array{allocated: float, spent: float, available: float}>
     */
    public static function balances(): array
    {
        $activity = self::activityTotals(null);

        $balances = [];

        foreach (array_keys(Expense::ACCOUNTS) as $account) {
            $balances[$account] = [
                'allocated' => $activity[$account]['allocated'],
                'spent' => $activity[$account]['spent'],
                'available' => round($activity[$account]['allocated'] - $activity[$account]['spent'], 2),
            ];
        }

        return $balances;
    }

    /**
     * Same allocated/spent figures as balances(), but scoped to the given
     * period ('week', 'month', 'year', or 'all') instead of all-time - for
     * the Allocation Accounts period filter. Carries no 'available' key:
     * the headline available balance is always the all-time one from
     * balances(), never a period-scoped figure.
     *
     * @return array<string, array{allocated: float, spent: float}>
     */
    public static function periodActivity(string $period): array
    {
        return self::activityTotals(self::periodRange($period));
    }

    /**
     * @return array{0: Carbon, 1: Carbon}|null Null means all-time (no filter).
     */
    protected static function periodRange(string $period): ?array
    {
        return match ($period) {
            'week' => [now()->startOfWeek(), now()->endOfDay()],
            'month' => [now()->startOfMonth(), now()->endOfDay()],
            'year' => [now()->startOfYear(), now()->endOfDay()],
            default => null,
        };
    }

    /**
     * @param  array{0: Carbon, 1: Carbon}|null  $range
     * @return array<string, array{allocated: float, spent: float}>
     */
    protected static function activityTotals(?array $range): array
    {
        $allocated = array_fill_keys(array_keys(Expense::ACCOUNTS), 0.0);

        foreach (self::eligibleIncome($range) as $income) {
            foreach (self::allocationForAmount($income['amount'], $income['date']) as $account => $amount) {
                $allocated[$account] += $amount;
            }
        }

        $spent = array_fill_keys(array_keys(Expense::ACCOUNTS), 0.0);

        Expense::paid()
            ->whereNotNull('account')
            ->when($range, fn ($query) => $query->whereBetween('expense_date', $range))
            ->get(['account', 'amount', 'category'])
            ->each(function (Expense $expense) use (&$spent) {
                $signedAmount = $expense->isIncome() ? -(float) $expense->amount : (float) $expense->amount;
                $spent[$expense->account] = ($spent[$expense->account] ?? 0.0) + $signedAmount;
            });

        SmartAccountTransfer::query()
            ->when($range, fn ($query) => $query->whereBetween('created_at', $range))
            ->get(['from_account', 'to_account', 'amount'])
            ->each(function (SmartAccountTransfer $transfer) use (&$spent) {
                $spent[$transfer->from_account] = ($spent[$transfer->from_account] ?? 0.0) + (float) $transfer->amount;
                $spent[$transfer->to_account] = ($spent[$transfer->to_account] ?? 0.0) - (float) $transfer->amount;
            });

        $totals = [];

        foreach (array_keys(Expense::ACCOUNTS) as $account) {
            $totals[$account] = [
                'allocated' => round($allocated[$account], 2),
                'spent' => round($spent[$account], 2),
            ];
        }

        return $totals;
    }

    /**
     * How much is currently available to spend from the given account -
     * what an expense's amount is checked against before it's allowed to
     * actually be paid (see ExpenseController::store() and
     * ExpenseApprovalController::pay()).
     */
    public static function available(string $account): float
    {
        return self::balances()[$account]['available'] ?? 0.0;
    }

    /**
     * The spending guard: rejects an expense amount that would overdraw
     * its account, the same way a normal validation failure would. Only
     * call this for an actual outflow - never for an income-category
     * expense (a return/top-up can't overdraw anything).
     *
     * A no-op until a Director has actually configured allocation
     * percentages at least once - Smart Finance ships dormant, it must
     * never start blocking every expense in a school that hasn't opted
     * into it yet.
     *
     * @throws ValidationException
     */
    public static function assertCanAfford(string $account, float $amount): void
    {
        if (SmartAllocationSetting::current() === null) {
            return;
        }

        $available = self::available($account);

        if ($amount > $available) {
            $accountLabel = Expense::ACCOUNTS[$account] ?? $account;

            throw ValidationException::withMessages([
                'amount' => "This would exceed the {$accountLabel} account's available balance (₦".number_format($available, 2).' available).',
            ]);
        }
    }

    /**
     * A combined, chronological transaction history for one account -
     * every allocation it received from income, and every expense paid
     * from it - for that account's own drill-down view.
     *
     * @return Collection<int, array{date: Carbon, type: string, description: string, amount: float, person: string|null}>
     */
    public static function transactionsFor(string $account): Collection
    {
        $allocationRows = self::eligibleIncome()
            ->map(function (array $income) use ($account) {
                $amount = self::allocationForAmount($income['amount'], $income['date'])[$account] ?? 0.0;

                return $amount == 0.0 ? null : [
                    'date' => $income['date'],
                    'type' => 'allocation',
                    'description' => 'Allocated from income received',
                    'amount' => $amount,
                    'person' => null,
                ];
            })
            ->filter()
            ->values();

        $expenseRows = Expense::paid()
            ->where('account', $account)
            ->with(['resolvedBy', 'requestedBy'])
            ->get()
            ->map(fn (Expense $expense) => [
                'date' => $expense->expense_date,
                'type' => $expense->isIncome() ? 'return' : 'expense',
                'description' => Expense::CATEGORIES[$expense->category] ?? $expense->category,
                'amount' => $expense->isIncome() ? (float) $expense->amount : -(float) $expense->amount,
                'person' => $expense->resolvedBy?->name ?? $expense->requestedBy?->name,
            ]);

        $transferRows = SmartAccountTransfer::where('from_account', $account)
            ->orWhere('to_account', $account)
            ->with('createdBy')
            ->get()
            ->map(function (SmartAccountTransfer $transfer) use ($account) {
                $isOutgoing = $transfer->from_account === $account;
                $otherAccount = Expense::ACCOUNTS[$isOutgoing ? $transfer->to_account : $transfer->from_account]
                    ?? ($isOutgoing ? $transfer->to_account : $transfer->from_account);

                return [
                    'date' => $transfer->created_at,
                    'type' => 'transfer',
                    'description' => ($isOutgoing ? 'Transfer to ' : 'Transfer from ').$otherAccount.($transfer->reason ? " ({$transfer->reason})" : ''),
                    'amount' => $isOutgoing ? -(float) $transfer->amount : (float) $transfer->amount,
                    'person' => $transfer->createdBy?->name,
                ];
            });

        return $allocationRows->concat($expenseRows)->concat($transferRows)->sortBy('date')->values();
    }

    /**
     * Every paid student Payment and every CorporatePayment - the two
     * income streams Smart Finance allocates across the four accounts.
     *
     * @param  array{0: Carbon, 1: Carbon}|null  $range
     * @return Collection<int, array{amount: float, date: Carbon}>
     */
    protected static function eligibleIncome(?array $range = null): Collection
    {
        $payments = Payment::where('status', 'paid')
            ->when($range, fn ($query) => $query->whereBetween('payment_date', $range))
            ->get(['amount', 'payment_date'])
            ->map(fn (Payment $payment) => ['amount' => (float) $payment->amount, 'date' => $payment->payment_date]);

        $corporatePayments = CorporatePayment::query()
            ->when($range, fn ($query) => $query->whereBetween('payment_date', $range))
            ->get(['amount', 'payment_date'])
            ->map(fn (CorporatePayment $payment) => ['amount' => (float) $payment->amount, 'date' => $payment->payment_date]);

        return $payments->concat($corporatePayments);
    }
}
