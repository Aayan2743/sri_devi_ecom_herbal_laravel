<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        // Get active banners from cache or database
        $banners = Cache::remember('home_banners', 3600, function () {
            return Banner::query()
                ->select([
                    'id',
                    'title',
                    'subtitle',
                    'desktop_image',
                    'mobile_image',
                    'alt_text',
                    'button_text',
                    'button_url',
                    'target',
                ])
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
        });

        $categories_old = Cache::remember('home_categories', 3600, function () {
            return \App\Models\Category::query()
                ->select([
                    'id',
                    'name',
                    'slug',
                    'image',
                    'sort_order',
                ])
                ->where('is_active', true)
                ->whereNull('parent_id')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->limit(8)
                ->get();
        });

        $categories = Cache::remember('home_categories_with_products', 3600, function () {

            return Category::query()
                ->select([
                    'id',
                    'name',
                    'slug',
                    'image',
                    'sort_order',
                ])
                ->where('is_active', true)
                ->whereNull('parent_id')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->limit(8)
                ->with([
                    'products' => function ($query) {
                        $query->select([
                            'id',
                            'category_id',
                            'name',
                            'slug',
                            'product_type',
                            'price',
                            'sale_price',
                            'is_active',
                            'sort_order',
                        ])
                            ->where('is_active', true)
                            ->orderBy('sort_order')
                            ->orderBy('id')
                            ->limit(6)
                            ->with([
                                'images'   => function ($imageQuery) {
                                    $imageQuery->select([
                                        'id',
                                        'product_id',
                                        'image_path',
                                        'alt_text',
                                        'is_primary',
                                        'sort_order',
                                    ])
                                        ->orderByDesc('is_primary')
                                        ->orderBy('sort_order')
                                        ->limit(1);
                                },

                                'variants' => function ($variantQuery) {
                                    $variantQuery->select([
                                        'id',
                                        'product_id',
                                        'price',
                                        'sale_price',
                                        'is_active',
                                        'sort_order',
                                    ])
                                        ->where('is_active', true)
                                        ->orderByRaw(
                                            'CASE WHEN sale_price > 0 THEN sale_price ELSE price END ASC'
                                        )
                                        ->limit(1);
                                },
                            ]);
                    },
                ])
                ->get();
        });

        $wishlistProductIds = [];

        if (auth('customer')->check()) {
            $wishlistProductIds = auth('customer')->user()
                ->wishlist()
                ->with('items:id,wishlist_id,product_id')
                ->first()?->items
                ->pluck('product_id')
                ->all() ?? [];
        }

        return view('frontend.home', compact('banners', 'categories', 'wishlistProductIds'));
    }

}
