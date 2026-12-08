<?php
namespace App\Http\Controllers\Telecaller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;

class CheckoutController extends Controller
{
    /**
     * Display checkout preparation page for a customer.
     */

    public function create(Customer $customer)
    {
        // Customer cart
        $cartItems = $customer->cartItems()
            ->with([
                'product'        => function ($query) {
                    $query->select([
                        'id', 'name', 'sku', 'price', 'sale_price',
                        'product_type', 'stock_quantity', 'manage_stock',
                        'is_active',
                    ]);
                },
                'product.images' => function ($query) {
                    $query->orderByDesc('is_primary')
                        ->orderBy('sort_order');
                },
                'variant'        => function ($query) {
                    $query->select([
                        'id', 'product_id', 'name', 'sku',
                        'price', 'sale_price', 'stock_quantity',
                        'manage_stock', 'is_active',
                    ]);
                },
                'variant.attributeValues',
            ])
            ->latest('id')
            ->get();

        // Customer wishlist
        $wishlistItems = $customer->wishlistItems()
            ->with([
                'product'          => function ($query) {
                    $query->select([
                        'id', 'name', 'sku', 'price', 'sale_price',
                        'product_type', 'stock_quantity', 'manage_stock',
                        'is_active',
                    ]);
                },
                'product.images'   => function ($query) {
                    $query->orderByDesc('is_primary')
                        ->orderBy('sort_order');
                },
                'product.variants' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('sort_order')
                        ->select([
                            'id', 'product_id', 'name', 'sku',
                            'price', 'sale_price', 'stock_quantity',
                            'manage_stock', 'is_active',
                        ]);
                },
                'product.variants.attributeValues',
            ])
            ->latest('id')
            ->get();

        // Active product catalogue
        $products = Product::query()
            ->where('is_active', true)
            ->with([
                'images'   => function ($query) {
                    $query->orderByDesc('is_primary')
                        ->orderBy('sort_order');
                },
                'variants' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('sort_order')
                        ->select([
                            'id', 'product_id', 'name', 'sku',
                            'price', 'sale_price', 'stock_quantity',
                            'manage_stock', 'is_active',
                        ]);
                },
                'variants.attributeValues',
            ])
            ->select([
                'id', 'category_id', 'name', 'sku',
                'price', 'sale_price', 'product_type',
                'stock_quantity', 'manage_stock', 'is_active',
            ])
            ->orderBy('name')
            ->get();

        // Categories with active product counts
        $categories = Category::query()
            ->select(['id', 'name'])
            ->withCount([
                'products as products_count' => function ($query) {
                    $query->where('is_active', true);
                },
            ])
            ->orderBy('name')
            ->get();

        // Customer addresses
        $addresses = $customer->addresses()
            ->orderByDesc('is_default')
            ->latest('id')
            ->get();

        return view('telecaller.checkout.create', compact(
            'customer',
            'cartItems',
            'wishlistItems',
            'products',
            'categories',
            'addresses'
        ));
    }

}
