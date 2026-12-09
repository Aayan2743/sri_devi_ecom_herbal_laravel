<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'payment_gateway',
        'transaction_id',
        'gateway_order_id',
        'amount',
        'currency',
        'status',
        'gateway_payment_id',
        'failure_reason',
        'gateway_response',
        'paid_at',
        'telecaller_checkout_payment_link_id',
    ];

    protected function casts(): array
    {
        return [
            'amount'           => 'decimal:2',
            'gateway_response' => 'array',
            'paid_at'          => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function telecallerCheckoutPaymentLink(): BelongsTo
    {
        return $this->belongsTo(
            \App\Models\TelecallerCheckoutPaymentLink::class,
            'telecaller_checkout_payment_link_id'
        );
    }

}
