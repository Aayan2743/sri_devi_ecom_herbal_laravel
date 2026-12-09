<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TelecallerCheckout extends Model
{
    protected $fillable = [
        'customer_id',
        'telecaller_id',
        'token_hash',
        'address_id',
        'order_id',
        'subtotal',
        'discount',
        'shipping_charge',
        'tax_amount',
        'total_amount',
        'discount_type',
        'discount_note',
        'status',
        'expires_at',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal'        => 'decimal:2',
            'discount'        => 'decimal:2',
            'shipping_charge' => 'decimal:2',
            'tax_amount'      => 'decimal:2',
            'total_amount'    => 'decimal:2',
            'expires_at'      => 'datetime',
            'paid_at'         => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function telecaller(): BelongsTo
    {
        return $this->belongsTo(Telecaller::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(TelecallerCheckoutItem::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null
        && $this->expires_at->isPast();
    }
    public function isUsable(): bool
    {
        return in_array($this->status, [
            'draft',
            'link_generated',
            'follow_up',
        ], true)
        && ! $this->isExpired()
        && $this->order_id === null;
    }

    public function paymentLinks()
    {
        return $this->hasMany(
            \App\Models\TelecallerCheckoutPaymentLink::class,
            'telecaller_checkout_id'
        )->latest();
    }
}
