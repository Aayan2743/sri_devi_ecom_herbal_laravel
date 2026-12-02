<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductControllers extends Controller
{
    public function show(string $slug)
    {
        $product = Product::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with([
                'category:id,name,slug',
                'brand:id,name,slug',
                'images',
                'variants' => function ($query) {
                    $query->where('is_active', true)
                        ->with('attributeValues.attribute')
                        ->orderBy('sort_order');
                },
            ])
            ->firstOrFail();

        $relatedProducts = Product::query()
            ->where('category_id', $product->category_id)
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->with('images')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        return view('frontend.products.show', compact(
            'product',
            'relatedProducts'
        ));
    }
}
