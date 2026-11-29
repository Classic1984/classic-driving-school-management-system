<?php

namespace App\Models;

use Database\Factories\SmartAllocationSettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One complete, dated snapshot of the Smart Finance allocation split - a
 * Director "changing the percentages" inserts a new row rather than
 * editing an existing one (see SmartAllocationSettingController::store()),
 * so every payment is always allocated using whatever split was actually
 * in effect on its own date, never one retroactively changed later.
 */
class SmartAllocationSetting extends Model
{
    /** @use HasFactory<SmartAllocationSettingFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'operating_percentage',
        'savings_percentage',
        'projects_percentage',
        'personal_percentage',
        'effective_from',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'operating_percentage' => 'decimal:2',
            'savings_percentage' => 'decimal:2',
            'projects_percentage' => 'decimal:2',
            'personal_percentage' => 'decimal:2',
            'effective_from' => 'date:Y-m-d',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * This setting's percentage for the given account, as a plain float.
     */
    public function percentageFor(string $account): float
    {
        return (float) match ($account) {
            'operating' => $this->operating_percentage,
            'savings' => $this->savings_percentage,
            'projects' => $this->projects_percentage,
            'personal' => $this->personal_percentage,
            default => 0,
        };
    }

    /**
     * The setting actually in effect on the given date - the most recent
     * one whose effective_from isn't after it. Null if no setting had
     * been configured yet by that date (Smart Finance simply hasn't been
     * set up - nothing to allocate against).
     */
    public static function effectiveOn(Carbon|string $date): ?self
    {
        return static::where('effective_from', '<=', $date)
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->first();
    }

    /**
     * The setting currently in effect (as of today) - what the Smart
     * Finance settings page shows as "current" and pre-fills its form
     * with.
     */
    public static function current(): ?self
    {
        return static::effectiveOn(now()->toDateString());
    }
}
