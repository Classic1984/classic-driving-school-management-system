<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Expense;
use App\Models\ExpenseBudget;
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
     * than an outflow (see Expense::INCOME_CATEGORIES) are excluded; a
     * spending cap makes no sense against money coming back in.
     */
    public function index(Request $request): View
    {
        $month = (int) $request->query('month', now()->month);
        $year = (int) $request->query('year', now()->year);

        $categories = collect(Expense::CATEGORIES)
            ->except(Expense::INCOME_CATEGORIES)
            ->map(fn (string $label, string $category) => [
                'category' => $category,
                'label' => $label,
                ...ExpenseBudget::usageFor($category, $month, $year),
            ])
            ->values();

        return view('expenses.budgets.index', compact('categories', 'month', 'year'));
    }

    /**
     * Set (or replace) one category's budget for one calendar month -
     * there is only ever one figure per category/month, see the
     * expense_budgets unique index.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', Rule::in(array_diff(array_keys(Expense::CATEGORIES), Expense::INCOME_CATEGORIES))],
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2000,2100'],
            'amount' => ['required', 'numeric', 'min:0'],
        ]);

        ExpenseBudget::updateOrCreate(
            ['category' => $validated['category'], 'month' => $validated['month'], 'year' => $validated['year']],
            ['amount' => $validated['amount'], 'created_by' => $request->user()->id]
        );

        $categoryLabel = Expense::CATEGORIES[$validated['category']] ?? $validated['category'];

        ActivityLog::record("Set the {$categoryLabel} budget for {$validated['month']}/{$validated['year']} to ₦".number_format($validated['amount'], 2));

        return Redirect::route('expenses.budgets.index', ['month' => $validated['month'], 'year' => $validated['year']])
            ->with('status', 'budget-saved');
    }
}
