<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Add product to customer wishlist.
     */
    public function store(Product $product): RedirectResponse
    {
        $customer = Auth::guard('customer')->user();

        $wishlist = $customer->wishlist()->firstOrCreate([]);

        $wishlist->items()->firstOrCreate([
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Product added to wishlist.');
    }

    /**
     * Remove product from customer wishlist.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $customer = Auth::guard('customer')->user();

        $wishlist = $customer->wishlist;

        if ($wishlist) {
            $wishlist->items()
                ->where('product_id', $product->id)
                ->delete();
        }

        return back()->with('success', 'Product removed from wishlist.');
    }

    public function index()
    {
        $customer = auth('customer')->user();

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
