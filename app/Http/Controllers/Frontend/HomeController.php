<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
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

        $categories = Cache::remember('home_categories', 3600, function () {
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

        return view('frontend.home', compact('banners', 'categories'));
    }
}
