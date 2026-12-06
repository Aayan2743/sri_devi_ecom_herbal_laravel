<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'sku',
        'hsn_code',
        'category_id',
        'brand_id',
        'product_type',
        'short_description',
        'description',
        'price',
        'sale_price',
        'tax_rate',
        'tax_inclusive',
        'seo_title',
        'meta_description',
        'is_featured',
        'is_active',
        'sort_order',
        'stock_quantity',
        'manage_stock',
    ];

    protected function casts(): array
    {
        return [
            'price'          => 'decimal:2',
            'sale_price'     => 'decimal:2',
            'tax_rate'       => 'decimal:2',
            'tax_inclusive'  => 'boolean',
            'is_featured'    => 'boolean',
            'is_active'      => 'boolean',
            'sort_order'     => 'integer',
            'stock_quantity' => 'integer',
            'manage_stock'   => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)
            ->orderBy('sort_order');
    }
}
