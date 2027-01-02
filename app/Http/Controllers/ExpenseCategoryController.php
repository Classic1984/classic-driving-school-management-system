<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Director-only management of the expense category taxonomy (see
 * ExpenseCategory) - creating a new group or subcategory, renaming
 * either, and deactivating/reactivating one. Nothing here is ever hard
 * deleted: a category still referenced by historical expenses/budgets
 * must keep resolving to a name (see Expense::categoryLabels()), so
 * deactivating is the only way to retire one from future use.
 */
class ExpenseCategoryController extends Controller
{
    public function index(): View
    {
        $groups = ExpenseCategory::groups()
            ->with(['children' => fn ($query) => $query->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();

        return view('expenses.categories.index', compact('groups'));
    }

    /**
     * Create a new top-level group (parent_id omitted) or a new
     * subcategory under an existing group (parent_id given).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'parent_id' => ['nullable', Rule::exists('expense_categories', 'id')->whereNull('parent_id')],
            'name' => ['required', 'string', 'max:255'],
            'is_income' => ['sometimes', 'boolean'],
        ]);

        $slug = $this->uniqueSlug($validated['name']);

        $sortOrder = ExpenseCategory::where('parent_id', $validated['parent_id'] ?? null)->max('sort_order');

        $category = ExpenseCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'parent_id' => $validated['parent_id'] ?? null,
            'is_income' => $request->boolean('is_income'),
            'sort_order' => $sortOrder === null ? 0 : $sortOrder + 1,
            'created_by' => $request->user()->id,
        ]);

        $kind = $category->isGroup() ? 'category group' : 'subcategory';
        ActivityLog::record("Created the \"{$category->name}\" expense {$kind}");

        return back()->with('status', 'category-created');
    }

    public function update(Request $request, ExpenseCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $oldName = $category->name;
        $category->update(['name' => $validated['name']]);

        ActivityLog::record("Renamed expense category \"{$oldName}\" to \"{$category->name}\"");

        return back()->with('status', 'category-updated');
    }

    /**
     * Flip a category active/inactive. Deactivating a group also
     * deactivates its subcategories, since none of them should remain
     * pickable once their group is retired; reactivating a group leaves
     * its subcategories as they were (a Director may have deliberately
     * deactivated some of them individually).
     */
    public function toggle(ExpenseCategory $category): RedirectResponse
    {
        $category->update(['is_active' => ! $category->is_active]);

        if ($category->isGroup() && ! $category->is_active) {
            $category->children()->update(['is_active' => false]);
        }

        $state = $category->is_active ? 'Reactivated' : 'Deactivated';
        ActivityLog::record("{$state} expense category \"{$category->name}\"");

        return back()->with('status', 'category-toggled');
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name, '_');
        $slug = $base;
        $suffix = 2;

        while (ExpenseCategory::where('slug', $slug)->exists()) {
            $slug = "{$base}_{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
