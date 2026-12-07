<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Add product to customer wishlist.
     */
    public function store(Request $request, Product $product)
    {
        if (! $product->is_active) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product is not available.',
                ], 422);
            }

            return back()->withErrors([
                'wishlist' => 'Product is not available.',
            ]);
        }

        $customer = Auth::guard('customer')->user();

        $wishlist = $customer->wishlist()->firstOrCreate([]);

        $wishlist->items()->firstOrCreate([
            'product_id' => $product->id,
        ]);

        $count = $wishlist->items()->count();

        if ($request->expectsJson()) {
            return response()->json([
                'success'        => true,
                'message'        => 'Product added to wishlist.',
                'wishlist_count' => $count,
            ]);
        }

        return back()->with('success', 'Product added to wishlist.');
    }

    /**
     * Remove product from customer wishlist.
     */
    public function destroy(Request $request, Product $product)
    {
        $customer = Auth::guard('customer')->user();

        $wishlist = $customer->wishlist;

        if ($wishlist) {
            $wishlist->items()
                ->where('product_id', $product->id)
                ->delete();
        }

        $count = $wishlist
            ? $wishlist->items()->count()
            : 0;

        if ($request->expectsJson()) {
            return response()->json([
                'success'        => true,
                'message'        => 'Product removed from wishlist.',
                'wishlist_count' => $count,
            ]);
        }

        return back()->with('success', 'Product removed from wishlist.');
    }

    /**
     * Display customer wishlist.
     */
    public function index()
    {
        $customer = Auth::guard('customer')->user();

        $wishlistItems = \App\Models\WishlistItem::query()
            ->whereHas('wishlist', function ($query) use ($customer) {
                $query->where('customer_id', $customer->id);
            })
            ->with([
                'product.images',
                'product.variants' => function ($query) {
                    $query->where('is_active', true);
                },
            ])
            ->latest('id')
            ->paginate(12);

        return view('frontend.wishlist.index', compact('wishlistItems'));
    }
}
