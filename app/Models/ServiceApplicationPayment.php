<?php

namespace App\Models;

use Database\Factories\ServiceApplicationPaymentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One payment recorded against a ServiceApplication - supports part
 * payments the same way PaymentAllocation does for a StudentService
 * charge, just scoped to the Service Applicants module instead of being
 * tied to the central Payment ledger.
 */
class ServiceApplicationPayment extends Model
{
    /** @use HasFactory<ServiceApplicationPaymentFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'service_application_id',
        'amount',
        'payment_method',
        'paid_at',
        'reference_number',
        'notes',
        'recorded_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'date:Y-m-d',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(ServiceApplication::class, 'service_application_id');
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
