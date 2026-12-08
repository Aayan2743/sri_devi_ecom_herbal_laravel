<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_id',
        'address_id',
        'subtotal',
        'shipping_charge',
        'discount',
        'tax_amount',
        'total_amount',
        'payment_method',
        'payment_status',
        'order_status',
        'customer_note',
        'created_by_telecaller_id',
    ];

    protected function casts(): array
    {
        return [
            'subtotal'        => 'decimal:2',
            'shipping_charge' => 'decimal:2',
            'discount'        => 'decimal:2',
            'tax_amount'      => 'decimal:2',
            'total_amount'    => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    public function returns(): HasMany
    {
        return $this->hasMany(OrderReturn::class, 'order_id');
    }

    public function couponUsages(): HasMany
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function createdByTelecaller(): BelongsTo
    {
        return $this->belongsTo(Telecaller::class, 'created_by_telecaller_id');
    }
}
