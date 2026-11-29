<?php

namespace App\Models;

use Database\Factories\SmartAccountTransferFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A Director moving money from one Smart Finance account to another -
 * e.g. topping up Business Operating from Savings to cover a shortfall.
 * This is the "authorise permitted financial adjustments" action the
 * allocation percentages alone don't cover: a percentage change only
 * ever affects future income, it can never move what's already been
 * allocated. Like everything else in Smart Finance, this never touches
 * a real bank account - it's an internal reassignment between the
 * ledger's own four buckets (see SmartFinanceService::balances()).
 */
class SmartAccountTransfer extends Model
{
    /** @use HasFactory<SmartAccountTransferFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'from_account',
        'to_account',
        'amount',
        'reason',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
