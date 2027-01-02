<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * An expense category, in a two-level taxonomy: 10 top-level groups
 * (parent_id null - e.g. "Vehicle Operations & Maintenance") each holding
 * several subcategories (e.g. "Fuel and diesel"). Only a subcategory is
 * ever assigned to an expense - a group exists purely to organize the
 * category picker. Unlike the old Expense::CATEGORIES constant this
 * replaced, a Director can create, rename, and deactivate categories at
 * any time (see ExpenseCategoryController) - nothing here is fixed.
 */
class ExpenseCategory extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'is_active',
        'is_income',
        'sort_order',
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
            'is_active' => 'boolean',
            'is_income' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeGroups(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    public function scopeLeaves(Builder $query): Builder
    {
        return $query->whereNotNull('parent_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function isGroup(): bool
    {
        return $this->parent_id === null;
    }

    /**
     * Every leaf category's slug/name, active or not - for displaying the
     * category a past expense/budget was recorded against even if that
     * category has since been deactivated. Cached per-request since the
     * same lookup happens for every row in a list.
     *
     * @return array<string, string>
     */
    public static function labelMap(): array
    {
        return static::leaves()->orderBy('sort_order')->pluck('name', 'slug')->all();
    }

    /**
     * Active leaf categories only, grouped under their parent group's name
     * and in the same order the Director arranged them - for a category
     * picker's <optgroup> list. $includeSlug, when given, is added even if
     * inactive (and regardless of its own active state) so editing an
     * expense that already carries a since-deactivated category still
     * shows that category selected rather than silently dropping it.
     *
     * @return array<string, array<string, string>>
     */
    public static function groupedOptions(?string $includeSlug = null): array
    {
        $leaves = static::leaves()
            ->with('parent')
            ->where(fn (Builder $query) => $query->active()->when(
                $includeSlug,
                fn (Builder $q) => $q->orWhere('slug', $includeSlug)
            ))
            ->orderBy('sort_order')
            ->get();

        $byGroup = [];

        foreach ($leaves->sortBy(fn (self $leaf) => $leaf->parent?->sort_order ?? 0) as $leaf) {
            $groupName = $leaf->parent?->name ?? 'Other';
            $byGroup[$groupName][$leaf->slug] = $leaf->name;
        }

        return $byGroup;
    }

    /**
     * Slugs of every leaf category flagged as income (money coming back in
     * rather than going out) - see Expense::incomeCategorySlugs().
     *
     * @return list<string>
     */
    public static function incomeSlugs(): Collection
    {
        return static::leaves()->where('is_income', true)->pluck('slug');
    }
}
