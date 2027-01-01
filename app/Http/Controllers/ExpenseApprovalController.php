<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Expense;
use App\Models\ExpenseBudget;
use App\Notifications\ExpenseApprovedNotification;
use App\Notifications\ExpenseRejectedNotification;
use App\Services\SmartFinanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class ExpenseApprovalController extends Controller
{
    /**
     * Approve a pending expense request. Approval and payment are
     * deliberately separate events - this does not itself move any
     * money, it only clears the expense to be paid (see pay() below). A
     * pending request already counts toward its category's budget usage
     * (see ExpenseBudget::usageFor()), so if that usage is already at or
     * past 100% a Director must put a written justification on record
     * to approve it anyway - the override authority the budget spec
     * reserves exclusively to the Director.
     */
    public function approve(Request $request, Expense $expense): RedirectResponse
    {
        abort_unless($expense->isPending(), 404);

        $usage = ExpenseBudget::usageFor($expense->category, $expense->expense_date->month, $expense->expense_date->year);

        $validated = $request->validate([
            'budget_override_justification' => [$usage['level'] === 'over' ? 'required' : 'nullable', 'string', 'max:1000'],
        ]);

        $expense->update([
            'status' => 'approved',
            'resolved_by' => request()->user()->id,
            'resolved_at' => now(),
            'budget_override_justification' => $validated['budget_override_justification'] ?? null,
        ]);

        if ($expense->requestedBy) {
            $expense->requestedBy->notify(new ExpenseApprovedNotification($expense));
        }

        ActivityLog::record('Approved an expense request of ₦'.number_format((float) $expense->amount, 2)." ({$expense->category})");

        return Redirect::route('approvals.index')->with('status', 'expense-request-approved');
    }

    /**
     * Reject a pending expense request. It never enters the expenditure
     * totals - rejecting one is final, and always requires a reason so
     * the Accountant who submitted it knows why.
     */
    public function reject(Request $request, Expense $expense): RedirectResponse
    {
        abort_unless($expense->isPending(), 404);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $expense->update([
            'status' => 'rejected',
            'resolved_by' => request()->user()->id,
            'resolved_at' => now(),
            'rejection_reason' => $validated['rejection_reason'] ?? null,
        ]);

        if ($expense->requestedBy) {
            $expense->requestedBy->notify(new ExpenseRejectedNotification($expense));
        }

        ActivityLog::record("Rejected an expense request ({$expense->category})");

        return Redirect::route('approvals.index')->with('status', 'expense-request-rejected');
    }

    /**
     * Record that an approved expense has actually been paid out. This is
     * the moment it enters the expenditure totals - approving a request
     * only clears it to be paid, it doesn't move any money itself.
     */
    public function pay(Expense $expense): RedirectResponse
    {
        abort_unless($expense->isApproved(), 404);

        // This is the moment the money actually leaves its account, so
        // this is where Smart Finance has to check it can actually
        // afford it - approving a request only cleared it to be paid,
        // it never checked the balance (see approve() above).
        if (! $expense->isIncome() && $expense->account !== null) {
            SmartFinanceService::assertCanAfford($expense->account, (float) $expense->amount);
        }

        $expense->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        ActivityLog::record('Paid an approved expense of ₦'.number_format((float) $expense->amount, 2)." ({$expense->category})");

        return Redirect::route('expenses.index')->with('status', 'expense-paid');
    }
}
