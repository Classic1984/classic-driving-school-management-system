<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Models\ActivityLog;
use App\Models\Expense;
use App\Models\User;
use App\Models\Vehicle;
use App\Notifications\ExpenseRequestedNotification;
use App\Services\SmartFinanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource. Supports an optional period and
     * category filter on top of the default unfiltered list; the "This
     * Month" total and trend on the summary card are always computed
     * against the real current month regardless of the filters applied
     * to the table below.
     */
    public function index(Request $request): View
    {
        $period = $request->query('period', 'all_time');
        $category = $request->query('category');

        $query = Expense::query();

        match ($period) {
            'this_month' => $query->whereMonth('expense_date', now()->month)->whereYear('expense_date', now()->year),
            'last_month' => $query->whereMonth('expense_date', now()->subMonthNoOverflow()->month)->whereYear('expense_date', now()->subMonthNoOverflow()->year),
            'this_year' => $query->whereYear('expense_date', now()->year),
            default => null,
        };

        if ($category) {
            $query->where('category', $category);
        }

        $expenses = (clone $query)->latest('expense_date')->paginate(10)->withQueryString();
        // Investment/Saving Return entries are money coming back in, not an
        // outflow, so they're excluded from every "how much did we spend"
        // total on this page - same treatment as the Finance Summary. A
        // pending or rejected expense hasn't actually left the business
        // (or never will), so these totals only count paid ones - the
        // list above still shows every status.
        $totalExpenses = (clone $query)->paid()->whereNotIn('category', Expense::incomeCategorySlugs())->sum('amount');
        $totalTransactions = (clone $query)->paid()->count();

        $totalThisMonth = Expense::paid()->whereMonth('expense_date', now()->month)->whereYear('expense_date', now()->year)->whereNotIn('category', Expense::incomeCategorySlugs())->sum('amount');
        $totalLastMonth = Expense::paid()->whereMonth('expense_date', now()->subMonthNoOverflow()->month)->whereYear('expense_date', now()->subMonthNoOverflow()->year)->whereNotIn('category', Expense::incomeCategorySlugs())->sum('amount');
        $percentChange = $totalLastMonth > 0 ? round((($totalThisMonth - $totalLastMonth) / $totalLastMonth) * 100) : null;

        return view('expenses.index', compact(
            'expenses', 'period', 'category', 'totalExpenses', 'totalTransactions', 'totalThisMonth', 'percentChange'
        ));
    }

    /**
     * A cheap snapshot the on-screen expense-update reminder polls to
     * decide whether anything changed since the last check. Count is
     * included alongside the latest updated_at because a hard delete
     * changes nothing's updated_at but does change the count.
     */
    public function lastUpdated(): JsonResponse
    {
        return response()->json([
            'count' => Expense::count(),
            'last_updated_at' => Expense::max('updated_at'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $vehicles = Vehicle::orderBy('name')->get();

        return view('expenses.create', compact('vehicles'));
    }

    /**
     * Store a newly created resource in storage. A Director's own entry
     * is immediately effective (status 'paid', same as every expense
     * recorded before this approval workflow existed); an Accountant's
     * submission either goes into the pending-approval queue and
     * notifies every Director, or is saved as a draft to finish later
     * and submit when ready - see StoreExpenseRequest::isDraft().
     */
    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['receipt_photo'], $data['action']);
        $data['account'] ??= 'operating';

        if ($request->hasFile('receipt_photo')) {
            $data['receipt_photo_path'] = $request->file('receipt_photo')->store('expense-receipts', 'public');
        }

        $data['reference_number'] = Expense::nextReferenceNumber(Carbon::parse($data['expense_date'])->year);

        if ($request->user()->isAccountant()) {
            $data['requested_by'] = $request->user()->id;
            $data['status'] = $request->isDraft() ? 'draft' : 'pending';
        } else {
            // A Director's own entry skips approval and is immediately a
            // real outflow (see Expense::STATUSES) - Smart Finance has to
            // check the account can actually afford it right here, since
            // there's no later "mark paid" step where this would
            // otherwise be caught (compare ExpenseApprovalController::pay()).
            if (! in_array($data['category'], Expense::incomeCategorySlugs(), true)) {
                SmartFinanceService::assertCanAfford($data['account'], (float) $data['amount']);
            }

            $data['status'] = 'paid';
            $data['paid_at'] = now();
        }

        $expense = Expense::create($data);

        if ($expense->isDraft()) {
            return Redirect::route('expenses.index')->with('status', 'expense-draft-saved');
        }

        if ($expense->isPending()) {
            Notification::send(User::where('role', 'director')->get(), new ExpenseRequestedNotification($expense));

            ActivityLog::record('Submitted an expense request of ₦'.number_format((float) $expense->amount, 2)." for Director approval ({$expense->category})");

            return Redirect::route('expenses.index')->with('status', 'expense-request-submitted');
        }

        ActivityLog::record('Recorded an expense of ₦'.number_format((float) $expense->amount, 2)." ({$expense->category})");

        return Redirect::route('expenses.index')->with('status', 'expense-created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Expense $expense): View
    {
        return view('expenses.show', compact('expense'));
    }

    /**
     * Show the form for editing the specified resource. A Director may
     * edit anything; an Accountant only their own still-unsubmitted
     * draft - see Expense::isEditableBy().
     */
    public function edit(Request $request, Expense $expense): View
    {
        abort_unless($expense->isEditableBy($request->user()), 403);

        $vehicles = Vehicle::orderBy('name')->get();

        return view('expenses.edit', compact('expense', 'vehicles'));
    }

    /**
     * Update the specified resource in storage. An Accountant updating
     * their own draft can either save it as a draft again or submit it
     * for Director approval, the same choice as when first recording it.
     */
    public function update(UpdateExpenseRequest $request, Expense $expense): RedirectResponse
    {
        $data = $request->validated();
        unset($data['receipt_photo'], $data['action']);

        if ($request->hasFile('receipt_photo')) {
            if ($expense->receipt_photo_path) {
                Storage::disk('public')->delete($expense->receipt_photo_path);
            }

            $data['receipt_photo_path'] = $request->file('receipt_photo')->store('expense-receipts', 'public');
        }

        $wasDraft = $expense->isDraft();

        if ($request->user()->isAccountant()) {
            $data['status'] = $request->isDraft() ? 'draft' : 'pending';
        }

        $expense->update($data);

        if ($wasDraft && $expense->isPending()) {
            Notification::send(User::where('role', 'director')->get(), new ExpenseRequestedNotification($expense));

            ActivityLog::record('Submitted an expense request of ₦'.number_format((float) $expense->amount, 2)." for Director approval ({$expense->category})");

            return Redirect::route('expenses.index')->with('status', 'expense-request-submitted');
        }

        ActivityLog::record("Updated an expense ({$expense->category})");

        return Redirect::route('expenses.index')->with('status', 'expense-updated');
    }

    /**
     * Remove the specified resource from storage. An approved or paid
     * expense can't be deleted outright - see Expense::canBeDeleted().
     */
    public function destroy(Expense $expense): RedirectResponse
    {
        abort_unless($expense->canBeDeleted(), 422);

        if ($expense->receipt_photo_path) {
            Storage::disk('public')->delete($expense->receipt_photo_path);
        }

        $category = $expense->category;
        $expense->delete();

        ActivityLog::record("Deleted an expense ({$category})");

        return Redirect::route('expenses.index')->with('status', 'expense-deleted');
    }
}
