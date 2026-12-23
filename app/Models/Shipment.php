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

        // Package details
        'weight_g',
        'length_cm',
        'width_cm',
        'height_cm',

        // Courier rate details
        'external_courier_id',
        'package_type',
        'rov_type',
        'estimated_shipping_charge',
        'rate_response',

        // Tracking details
        'tracking_number',
        'awb_number',
        'courier_name',
        'status',
        'current_status',
        'shipping_charge',
        'tracking_url',

        // Shipment dates
        'shipped_at',
        'delivered_at',

        // API integration
        'external_shipment_id',
        'external_order_id',
        'api_response',

        'notes',
    ];

    protected function casts(): array
    {
        return [
            'weight_g'                  => 'decimal:2',
            'length_cm'                 => 'decimal:2',
            'width_cm'                  => 'decimal:2',
            'height_cm'                 => 'decimal:2',
            'shipping_charge'           => 'decimal:2',
            'estimated_shipping_charge' => 'decimal:2',
            'shipped_at'                => 'datetime',
            'delivered_at'              => 'datetime',
            'api_response'              => 'array',
            'rate_response'             => 'array',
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
