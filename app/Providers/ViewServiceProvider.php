<?php
namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer('layouts.frontend', function ($view) {

            $categories = Cache::remember(
                'home_categories_v2',
                now()->addMinutes(10),
                function () {
                    return Category::query()
                        ->select('id', 'name', 'slug', 'image', 'sort_order')
                        ->where('is_active', true)
                        ->whereNull('parent_id')
                        ->orderBy('sort_order')
                        ->orderBy('name')
                        ->get();
                }
            );

            $view->with('categories', $categories);
        });
    }
}
