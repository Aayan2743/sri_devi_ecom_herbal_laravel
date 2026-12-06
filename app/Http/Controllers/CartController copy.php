<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'quantity'   => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::query()
            ->where('id', $validated['product_id'])
            ->where('is_active', true)
            ->with('images')
            ->firstOrFail();

        $variant = null;

        if (! empty($validated['variant_id'])) {
            $variant = ProductVariant::query()
                ->where('id', $validated['variant_id'])
                ->where('product_id', $product->id)
                ->where('is_active', true)
                ->firstOrFail();
        }

        if ($product->product_type === 'variable' && ! $variant) {
            return back()->withErrors([
                'variant_id' => 'Please select a product variant.',
            ]);
        }

        $cart = session()->get('cart', []);

        $key = $product->id . '_' . ($variant?->id ?? 'simple');

        $primaryImage = $product->images->firstWhere('is_primary', true) ?? $product->images->first();

        $price = $variant
            ? ($variant->sale_price > 0 && $variant->sale_price < $variant->price
                ? $variant->sale_price
                : $variant->price)
            : ($product->sale_price > 0 && $product->sale_price < $product->price
                ? $product->sale_price
                : $product->price);

        $cart[$key] = [
            'product_id'   => $product->id,
            'variant_id'   => $variant?->id,
            'name'         => $product->name,
            'variant_name' => $variant?->name,
            'image'        => $primaryImage?->image_path,
            'price'        => $price,
            'quantity'     => ($cart[$key]['quantity'] ?? 0) + $validated['quantity'],
        ];

        session()->put('cart', $cart);

        return back()->with('success', 'Product added to cart successfully.');
    }

    public function index()
    {
        $cart = session()->get('cart', []);

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return view('frontend.cart.index', compact('cart', 'subtotal'));
    }

    public function remove($key)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('cart', $cart);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Product removed from cart.');
    }

    public function update(Request $request, $key)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $cart = session()->get('cart', []);

        if (! isset($cart[$key])) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found.',
            ], 404);
        }

        $cart[$key]['quantity'] = $validated['quantity'];

        session()->put('cart', $cart);

        $itemTotal = $cart[$key]['price'] * $cart[$key]['quantity'];

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        $cartCount = collect($cart)->sum('quantity');

        return response()->json([
            'success'    => true,
            'item_total' => number_format($itemTotal, 2, '.', ''),
            'subtotal'   => number_format($subtotal, 2, '.', ''),
            'cart_count' => $cartCount,
        ]);
    }
}
