<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * A double-entry ledger derived from the school's existing paid Payments
 * and paid Expenses - not a separate system of record. Every transaction
 * already recorded elsewhere becomes one balanced entry here: a debit and
 * a credit of the same amount, between the two accounts it moved money
 * between. Editing a Payment or Expense still goes through their own
 * existing correction flows; this only reads what they already store.
 */
class GeneralLedgerService
{
    public const CASH_ACCOUNT = 'Cash/Bank';

    public const INCOME_ACCOUNT = 'Student Fees Income';

    /**
     * Money a payment collected on behalf of someone else, bundled into a
     * flat catalog service's price (e.g. a government processing fee) -
     * received as cash, but not the school's own income, so it's tracked
     * as a liability (owed out) rather than revenue until it's remitted.
     * See Service::$external_cost / StudentService::schoolRevenuePortion().
     */
    public const PASS_THROUGH_LIABILITY_ACCOUNT = 'Pass-Through Fees Payable';

    /**
     * The equity account an opening balance is credited (or, if the
     * school somehow ran a cumulative deficit, debited) against - the
     * standard double-entry counterpart to carrying a prior period's
     * cash position into a new one.
     */
    public const RETAINED_EARNINGS_ACCOUNT = 'Retained Earnings';

    /**
     * Every ledger entry for the given year, oldest first. If any paid
     * payment or paid expense predates this year, the very first entry
     * is a synthetic Opening Balance - the net Cash/Bank position
     * carried forward from every prior year - so a new year's ledger
     * starts from where the last one actually left off instead of
     * resetting Cash/Bank to zero.
     *
     * @return Collection<int, array{date: Carbon, type: string, reference: string, description: string, debit_account: string, credit_account: string, amount: float}>
     */
    public static function entries(int $year): Collection
    {
        $paymentEntries = Payment::where('status', 'paid')
            ->whereYear('payment_date', $year)
            ->with(['student', 'allocations.studentService'])
            ->get()
            ->flatMap(fn (Payment $payment) => self::paymentEntries($payment));

        $expenseEntries = Expense::paid()
            ->whereYear('expense_date', $year)
            ->get()
            ->map(fn (Expense $expense) => self::expenseEntry($expense));

        $entries = $paymentEntries->concat($expenseEntries);

        $openingBalance = self::openingCashBalance($year);

        if (abs($openingBalance) >= 0.01) {
            $entries->push([
                'date' => Carbon::create($year, 1, 1),
                'type' => 'opening_balance',
                'reference' => 'OPENING-BALANCE',
                'description' => 'Opening Balance brought forward from '.($year - 1).' and earlier',
                'debit_account' => $openingBalance > 0 ? self::CASH_ACCOUNT : self::RETAINED_EARNINGS_ACCOUNT,
                'credit_account' => $openingBalance > 0 ? self::RETAINED_EARNINGS_ACCOUNT : self::CASH_ACCOUNT,
                'amount' => abs($openingBalance),
            ]);
        }

        return $entries->sortBy('date')->values();
    }

    /**
     * The net Cash/Bank position (every paid payment, plus every paid
     * expense signed the same way cashMovements() signs them) across
     * every year before the given one - what a new year's books should
     * actually start from, rather than zero.
     */
    public static function openingCashBalance(int $year): float
    {
        $yearStart = Carbon::create($year, 1, 1)->toDateString();

        $income = (float) Payment::where('status', 'paid')
            ->where('payment_date', '<', $yearStart)
            ->sum('amount');

        $income += (float) Expense::paid()
            ->where('expense_date', '<', $yearStart)
            ->whereIn('category', Expense::incomeCategorySlugs())
            ->sum('amount');

        $outflow = (float) Expense::paid()
            ->where('expense_date', '<', $yearStart)
            ->whereNotIn('category', Expense::incomeCategorySlugs())
            ->sum('amount');

        return round($income - $outflow, 2);
    }

    /**
     * The year's revenue and expenses, each broken down by account, and
     * the resulting net income - built from the same entries() the
     * General Ledger shows, minus the Opening Balance entry (that's a
     * prior-period position, not this year's income).
     *
     * @return array{revenue: Collection<string, float>, expenses: Collection<string, float>, total_revenue: float, total_expenses: float, net_income: float}
     */
    public static function incomeStatement(int $year): array
    {
        $revenue = [];
        $expenses = [];

        foreach (self::entries($year) as $entry) {
            if ($entry['type'] === 'opening_balance') {
                continue;
            }

            if ($entry['type'] === 'payment') {
                // A payment entry crediting Pass-Through Fees Payable isn't
                // income - it's money collected on behalf of someone else,
                // so it's left out of revenue entirely (it shows up on the
                // Balance Sheet as a liability instead).
                if ($entry['credit_account'] === self::INCOME_ACCOUNT) {
                    $revenue[self::INCOME_ACCOUNT] = ($revenue[self::INCOME_ACCOUNT] ?? 0.0) + $entry['amount'];
                }

                continue;
            }

            // An expense entry debits Cash/Bank only when it's an income
            // category (money coming back in, e.g. an investment return) -
            // every other expense entry debits its own category account,
            // which is what actually left the business this year.
            if ($entry['debit_account'] === self::CASH_ACCOUNT) {
                $revenue[$entry['credit_account']] = ($revenue[$entry['credit_account']] ?? 0.0) + $entry['amount'];
            } else {
                $expenses[$entry['debit_account']] = ($expenses[$entry['debit_account']] ?? 0.0) + $entry['amount'];
            }
        }

        $revenue = collect($revenue)->sortKeys();
        $expenses = collect($expenses)->sortKeys();

        $totalRevenue = round((float) $revenue->sum(), 2);
        $totalExpenses = round((float) $expenses->sum(), 2);

        return [
            'revenue' => $revenue,
            'expenses' => $expenses,
            'total_revenue' => $totalRevenue,
            'total_expenses' => $totalExpenses,
            'net_income' => round($totalRevenue - $totalExpenses, 2),
        ];
    }

    /**
     * The school's financial position as of the end of the given year:
     * what it has (assets), what it owes (liabilities - this system
     * doesn't track any, so always zero), and what that leaves the
     * owners with (equity: the balance brought into the year, plus the
     * year's own net income). Assets are computed independently of
     * equity - via openingCashBalance() for the following year, a
     * separate aggregate query rather than reusing incomeStatement()'s
     * collection math - specifically so "balanced" is a real check, not
     * two copies of the same arithmetic agreeing with themselves.
     *
     * @return array{assets: Collection<string, float>, total_assets: float, liabilities: Collection<string, float>, total_liabilities: float, equity: Collection<string, float>, total_equity: float, balanced: bool}
     */
    public static function balanceSheet(int $year): array
    {
        $openingBalance = self::openingCashBalance($year);
        $netIncome = self::incomeStatement($year)['net_income'];

        $cashAsset = self::openingCashBalance($year + 1);

        // The Pass-Through Fees Payable balance as of the end of this year,
        // and as of the end of the prior year - the school has collected
        // this money as cash (it's part of $cashAsset) but hasn't earned
        // it, so it belongs on the liabilities side, not folded into
        // retained earnings the way plain cash would be.
        $passThroughLiability = self::passThroughLiabilityBalance(Carbon::create($year + 1, 1, 1));
        $priorPassThroughLiability = self::passThroughLiabilityBalance(Carbon::create($year, 1, 1));

        $retainedEarningsBroughtForward = round($openingBalance - $priorPassThroughLiability, 2);
        $totalEquity = round($retainedEarningsBroughtForward + $netIncome, 2);

        return [
            'assets' => collect([self::CASH_ACCOUNT => $cashAsset]),
            'total_assets' => $cashAsset,
            'liabilities' => $passThroughLiability > 0 ? collect([self::PASS_THROUGH_LIABILITY_ACCOUNT => $passThroughLiability]) : collect(),
            'total_liabilities' => $passThroughLiability,
            'equity' => collect([
                self::RETAINED_EARNINGS_ACCOUNT.' (brought forward)' => $retainedEarningsBroughtForward,
                "Net Income ({$year})" => $netIncome,
            ]),
            'total_equity' => $totalEquity,
            'balanced' => abs($cashAsset - ($totalEquity + $passThroughLiability)) < 0.01,
        ];
    }

    /**
     * One payment's ledger entries - usually a single Cash/Bank debit
     * against Student Fees Income for the full amount, but split into two
     * lines when any of its allocations fund a flat catalog service that
     * passes part of its price on to someone else (e.g. a government
     * processing fee) - see StudentService::schoolRevenuePortion(). The
     * passed-on portion still debits Cash (the money really did come in),
     * but credits Pass-Through Fees Payable instead of Student Fees
     * Income, so income statements only ever reflect what the school
     * actually keeps.
     *
     * @return list<array{date: Carbon, type: string, reference: string, description: string, debit_account: string, credit_account: string, amount: float}>
     */
    protected static function paymentEntries(Payment $payment): array
    {
        $revenue = self::schoolRevenueFor($payment);
        $passThrough = round((float) $payment->amount - $revenue, 2);

        $description = 'Payment received — '.($payment->student->name ?? 'Unknown student');
        $entries = [];

        if ($revenue > 0) {
            $entries[] = [
                'date' => $payment->payment_date,
                'type' => 'payment',
                'reference' => $payment->receipt_number,
                'description' => $description,
                'debit_account' => self::CASH_ACCOUNT,
                'credit_account' => self::INCOME_ACCOUNT,
                'amount' => $revenue,
            ];
        }

        if ($passThrough > 0) {
            $entries[] = [
                'date' => $payment->payment_date,
                'type' => 'payment',
                'reference' => $payment->receipt_number,
                'description' => $description.' (includes an amount passed on to a third party)',
                'debit_account' => self::CASH_ACCOUNT,
                'credit_account' => self::PASS_THROUGH_LIABILITY_ACCOUNT,
                'amount' => $passThrough,
            ];
        }

        return $entries;
    }

    /**
     * The portion of a payment's amount that's actually the school's own
     * income, after subtracting whatever its "service" allocations pass on
     * to a third party. A payment with no such allocations (training,
     * certificates, or a service with nothing passed on) keeps its full
     * amount as income. Requires allocations.studentService to already be
     * loaded.
     */
    protected static function schoolRevenueFor(Payment $payment): float
    {
        $passThrough = $payment->allocations
            ->filter(fn (PaymentAllocation $allocation) => $allocation->allocation_type === 'service' && $allocation->studentService !== null)
            ->sum(fn (PaymentAllocation $allocation) => (float) $allocation->amount - $allocation->studentService->schoolRevenuePortion((float) $allocation->amount));

        return round((float) $payment->amount - min($passThrough, (float) $payment->amount), 2);
    }

    /**
     * The cumulative Pass-Through Fees Payable balance as of a given
     * date - money collected on behalf of a third party that hasn't (as
     * far as this system tracks any remittance) been paid out - across
     * every paid payment before it. Mirrors openingCashBalance()'s "sum
     * everything before this point" shape, but isolated to just the
     * pass-through portion of each payment.
     */
    protected static function passThroughLiabilityBalance(Carbon $before): float
    {
        return (float) Payment::where('status', 'paid')
            ->where('payment_date', '<', $before->toDateString())
            ->with('allocations.studentService')
            ->get()
            ->sum(fn (Payment $payment) => (float) $payment->amount - self::schoolRevenueFor($payment));
    }

    /**
     * @return array{date: Carbon, type: string, reference: string, description: string, debit_account: string, credit_account: string, amount: float}
     */
    protected static function expenseEntry(Expense $expense): array
    {
        $account = Expense::categoryLabels()[$expense->category] ?? ucfirst(str_replace('_', ' ', $expense->category));

        $entry = [
            'date' => $expense->expense_date,
            'type' => 'expense',
            'reference' => 'EXP-'.$expense->id,
            'description' => $expense->description !== null && $expense->description !== ''
                ? $expense->description
                : $account,
            'amount' => (float) $expense->amount,
        ];

        // An investment/saving return is money coming back in, so it debits
        // Cash and credits its own income account - the reverse of every
        // other expense category, which debits the category and credits
        // Cash going out.
        return $expense->isIncome()
            ? $entry + ['debit_account' => self::CASH_ACCOUNT, 'credit_account' => $account]
            : $entry + ['debit_account' => $account, 'credit_account' => self::CASH_ACCOUNT];
    }

    /**
     * Every Cash/Bank movement between two dates (inclusive), signed for
     * matching against a bank statement - positive for money in, negative
     * for money out - each tagged with the Payment or Expense it came
     * from, for Bank Reconciliation to match against.
     *
     * @return Collection<int, array{date: Carbon, description: string, amount: float, source_type: string, source_id: int}>
     */
    public static function cashMovements(Carbon $from, Carbon $to): Collection
    {
        $paymentMovements = Payment::where('status', 'paid')
            ->whereBetween('payment_date', [$from->toDateString(), $to->toDateString()])
            ->with('student')
            ->get()
            ->map(fn (Payment $payment) => [
                'date' => $payment->payment_date,
                'description' => 'Payment received — '.($payment->student->name ?? 'Unknown student'),
                'amount' => (float) $payment->amount,
                'source_type' => 'payment',
                'source_id' => $payment->id,
            ]);

        $expenseMovements = Expense::paid()
            ->whereBetween('expense_date', [$from->toDateString(), $to->toDateString()])
            ->get()
            ->map(function (Expense $expense) {
                $entry = self::expenseEntry($expense);

                return [
                    'date' => $expense->expense_date,
                    'description' => $entry['description'],
                    'amount' => $expense->isIncome() ? (float) $expense->amount : -(float) $expense->amount,
                    'source_type' => 'expense',
                    'source_id' => $expense->id,
                ];
            });

        return $paymentMovements->concat($expenseMovements)
            ->sortBy('date')
            ->values();
    }

    /**
     * Each account's total debits and credits across the given entries,
     * plus whether the ledger balances (total debits == total credits,
     * which it always will by construction unless a rounding error makes
     * it worth surfacing).
     *
     * @param  Collection<int, array{debit_account: string, credit_account: string, amount: float}>  $entries
     * @return array{accounts: Collection<string, array{debit: float, credit: float}>, total_debit: float, total_credit: float, balanced: bool}
     */
    public static function trialBalance(Collection $entries): array
    {
        $accounts = [];

        foreach ($entries as $entry) {
            $accounts[$entry['debit_account']] ??= ['debit' => 0.0, 'credit' => 0.0];
            $accounts[$entry['credit_account']] ??= ['debit' => 0.0, 'credit' => 0.0];

            $accounts[$entry['debit_account']]['debit'] += $entry['amount'];
            $accounts[$entry['credit_account']]['credit'] += $entry['amount'];
        }

        $accounts = collect($accounts)->sortKeys();

        $totalDebit = round((float) $accounts->sum('debit'), 2);
        $totalCredit = round((float) $accounts->sum('credit'), 2);

        return [
            'accounts' => $accounts,
            'total_debit' => $totalDebit,
            'total_credit' => $totalCredit,
            'balanced' => abs($totalDebit - $totalCredit) < 0.01,
        ];
    }
}
