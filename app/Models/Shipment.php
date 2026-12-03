<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    protected $fillable = [
        'order_id',
        'shipping_method_id',
        'tracking_number',
        'awb_number',
        'courier_name',
        'status',
        'shipping_charge',
        'shipped_at',
        'delivered_at',
        'external_shipment_id',
        'external_order_id',
        'api_response',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'shipping_charge' => 'decimal:2',
            'shipped_at'      => 'datetime',
            'delivered_at'    => 'datetime',
            'api_response'    => 'array',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function shippingMethod(): BelongsTo
    {
        return $this->belongsTo(ShippingMethod::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ShipmentHistory::class);
    }
}
