<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TelecallerCheckoutItem extends Model
{
    protected $fillable = [
        'telecaller_checkout_id',
        'product_id',
        'product_variant_id',
        'product_name',
        'variant_name',
        'sku',
        'source',
        'unit_price',
        'quantity',
        'line_total',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'line_total' => 'decimal:2',
            'quantity'   => 'integer',
        ];
    }

    public function checkout(): BelongsTo
    {
        return $this->belongsTo(
            TelecallerCheckout::class,
            'telecaller_checkout_id'
        );
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(
            ProductVariant::class,
            'product_variant_id'
        );
    }
}
