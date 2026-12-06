<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Add product to cart.
     */
    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'quantity'   => ['required', 'integer', 'min:1', 'max:100'],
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

        if ($product->product_type === 'simple' && $variant) {
            return back()->withErrors([
                'variant_id' => 'Simple products cannot have variants.',
            ]);
        }

        $cart = $this->getCart();

        $key = $product->id . '_' . ($variant?->id ?? 'simple');

        $existingQuantity = (int) ($cart[$key]['quantity'] ?? 0);

        $newQuantity = $existingQuantity + $validated['quantity'];

        $availableStock = $this->getAvailableStock($product, $variant);

        if ($availableStock !== null && $newQuantity > $availableStock) {
            $message = "Only {$availableStock} units are available in stock.";

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return back()->withErrors([
                'quantity' => $message,
            ])->withInput();
        }

        $primaryImage = $product->images->firstWhere('is_primary', true) ?? $product->images->first();

        $price = $this->getProductPrice($product, $variant);

        $cart[$key] = [
            'product_id'   => $product->id,
            'variant_id'   => $variant?->id,
            'name'         => $product->name,
            'variant_name' => $variant?->name,
            'image'        => $primaryImage?->image_path,
            'price'        => $price,
            'quantity'     => $newQuantity,
        ];

        $this->saveCart($cart);

        if ($request->expectsJson()) {
            return response()->json([
                'success'    => true,
                'message'    => 'Product added to cart successfully.',
                'cart_count' => collect(session('cart', []))->sum('quantity'),
            ]);
        }

        return back()->with('success', 'Product added to cart successfully.');
    }

    /**
     * Display cart.
     */
    public function index()
    {
        $cart = $this->getCart();

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return view('frontend.cart.index', compact('cart', 'subtotal'));
    }

    /**
     * Remove cart item.
     */
    public function remove($key)
    {
        $cart = $this->getCart();

        if (isset($cart[$key])) {
            unset($cart[$key]);

            $this->saveCart($cart);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Product removed from cart.');
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, $key)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $cart = $this->getCart();

        if (! isset($cart[$key])) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found.',
            ], 404);
        }

        $item = $cart[$key];

        $product = Product::query()
            ->where('id', $item['product_id'])
            ->where('is_active', true)
            ->first();

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'This product is no longer available.',
            ], 422);
        }

        $variant = null;

        if (! empty($item['variant_id'])) {
            $variant = ProductVariant::query()
                ->where('id', $item['variant_id'])
                ->where('product_id', $product->id)
                ->where('is_active', true)
                ->first();

            if (! $variant) {
                return response()->json([
                    'success' => false,
                    'message' => 'This product variant is no longer available.',
                ], 422);
            }
        }

        if ($product->product_type === 'variable' && ! $variant) {
            return response()->json([
                'success' => false,
                'message' => 'Please select a valid product variant.',
            ], 422);
        }

        $availableStock = $this->getAvailableStock($product, $variant);

        if (
            $availableStock !== null &&
            $validated['quantity'] > $availableStock
        ) {
            return response()->json([
                'success' => false,
                'message' => "Only {$availableStock} units are available.",
                'available_stock' => $availableStock,
            ], 422);
        }

        // Refresh price from database.
        $cart[$key]['price'] = $this->getProductPrice($product, $variant);

        $cart[$key]['quantity'] = $validated['quantity'];

        $this->saveCart($cart);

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

    /**
     * Get current cart.
     * Logged-in customers use database cart.
     * Guests use session cart.
     */
    private function getCart(): array
    {
        $customer = Auth::guard('customer')->user();

        if (! $customer) {
            return session()->get('cart', []);
        }

        $databaseCart = $customer->cart()
            ->with([
                'items.product.images',
                'items.variant',
            ])
            ->first();

        // If customer has no database cart yet,
        // save any existing session cart.
        if (! $databaseCart) {
            $sessionCart = session()->get('cart', []);

            if (! empty($sessionCart)) {
                $this->saveDatabaseCart($customer, $sessionCart);
            }

            return $sessionCart;
        }

        // Convert database records into existing session structure.
        $cart = [];

        foreach ($databaseCart->items as $cartItem) {
            if (! $cartItem->product) {
                continue;
            }

            $product = $cartItem->product;
            $variant = $cartItem->variant;

            $primaryImage = $product->images->firstWhere(
                'is_primary',
                true
            ) ?? $product->images->first();

            $cart[$cartItem->item_key] = [
                'product_id'   => $product->id,
                'variant_id'   => $variant?->id,
                'name'         => $product->name,
                'variant_name' => $variant?->name,
                'image'        => $primaryImage?->image_path,
                'price'        => (float) $cartItem->unit_price,
                'quantity'     => $cartItem->quantity,
            ];
        }

        session()->put('cart', $cart);

        return $cart;
    }

    /**
     * Save cart to session and database when customer is logged in.
     */
    private function saveCart(array $cart): void
    {
        session()->put('cart', $cart);

        $customer = Auth::guard('customer')->user();

        if ($customer) {
            $this->saveDatabaseCart($customer, $cart);
        }
    }

    /**
     * Persist complete cart into database.
     */
    private function saveDatabaseCart($customer, array $cart): void
    {
        DB::transaction(function () use ($customer, $cart) {

            $databaseCart = $customer->cart()->firstOrCreate([]);

            foreach ($cart as $key => $item) {

                $databaseCart->items()->updateOrCreate(
                    [
                        'item_key' => $key,
                    ],
                    [
                        'product_id'         => $item['product_id'],
                        'product_variant_id' => $item['variant_id'] ?? null,
                        'quantity'           => $item['quantity'],
                        'unit_price'         => $item['price'],
                    ]
                );
            }

            // Remove database items that no longer exist in session cart.
            if (! empty($cart)) {
                $databaseCart->items()
                    ->whereNotIn('item_key', array_keys($cart))
                    ->delete();
            } else {
                $databaseCart->items()->delete();
            }
        });
    }

    /**
     * Calculate current product or variant price.
     */
    private function getProductPrice($product, $variant = null): float
    {
        $price = $variant
            ? $variant->price
            : $product->price;

        $salePrice = $variant
            ? $variant->sale_price
            : $product->sale_price;

        if ($salePrice > 0 && $salePrice < $price) {
            $price = $salePrice;
        }

        return (float) $price;
    }

    /**
     * Get available stock.
     * Returns null when stock management is disabled.
     */
    private function getAvailableStock(
        Product $product,
        ?ProductVariant $variant = null
    ): ?int {

        if ($variant) {
            if (! $variant->manage_stock) {
                return null;
            }

            return (int) $variant->stock_quantity;
        }

        if (! $product->manage_stock) {
            return null;
        }

        return (int) $product->stock_quantity;
    }
}
