<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Expense;
use App\Models\ExpenseBudget;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExpenseBudgetController extends Controller
{
    /**
     * Director-only view of every category's budget for one calendar
     * month, with its live actual/committed/available usage - see
     * ExpenseBudget::usageFor(). Categories that represent income rather
     * than an outflow (see Expense::incomeCategorySlugs()) are excluded; a
     * spending cap makes no sense against money coming back in.
     */
    public function index(Request $request): View
    {
        $month = (int) $request->query('month', now()->month);
        $year = (int) $request->query('year', now()->year);

        // Grouped by parent category (e.g. "Vehicle Operations &
        // Maintenance") rather than one long flat list - the taxonomy this
        // replaced had ~28 categories, this one has ~100, so a flat table
        // would be unwieldy.
        $groups = ExpenseCategory::leaves()->active()->where('is_income', false)
            ->with('parent')
            ->orderBy('sort_order')
            ->get()
            ->groupBy(fn (ExpenseCategory $leaf) => $leaf->parent?->name ?? 'Other')
            ->sortBy(fn ($leaves, $groupName) => $leaves->first()->parent?->sort_order ?? 0)
            ->map(fn ($leaves) => $leaves->map(fn (ExpenseCategory $leaf) => [
                'category' => $leaf->slug,
                'label' => $leaf->name,
                ...ExpenseBudget::usageFor($leaf->slug, $month, $year),
            ])->values());

        return view('expenses.budgets.index', compact('groups', 'month', 'year'));
    }

    /**
     * Set (or replace) one category's budget for one calendar month -
     * there is only ever one figure per category/month, see the
     * expense_budgets unique index.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', Rule::in(array_diff(array_keys(Expense::categoryLabels()), Expense::incomeCategorySlugs()))],
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2000,2100'],
            'amount' => ['required', 'numeric', 'min:0'],
        ]);

        ExpenseBudget::updateOrCreate(
            ['category' => $validated['category'], 'month' => $validated['month'], 'year' => $validated['year']],
            ['amount' => $validated['amount'], 'created_by' => $request->user()->id]
        );

        $categoryLabel = Expense::categoryLabels()[$validated['category']] ?? $validated['category'];

        ActivityLog::record("Set the {$categoryLabel} budget for {$validated['month']}/{$validated['year']} to ₦".number_format($validated['amount'], 2));

        return Redirect::route('expenses.budgets.index', ['month' => $validated['month'], 'year' => $validated['year']])
            ->with('status', 'budget-saved');
    }
}
