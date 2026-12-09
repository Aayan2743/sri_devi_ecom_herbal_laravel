<?php
namespace App\Http\Controllers\Telecaller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\TelecallerCheckout;
use App\Models\TelecallerCheckoutPaymentLink;
use App\Services\RazorpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
// use App\Models\TelecallerCheckoutPaymentLink;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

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
                        'id',
                        'name',
                        'sku',
                        'price',
                        'sale_price',
                        'product_type',
                        'stock_quantity',
                        'manage_stock',
                        'is_active',
                    ]);
                },
                'product.images' => function ($query) {
                    $query->orderByDesc('is_primary')
                        ->orderBy('sort_order');
                },
                'variant'        => function ($query) {
                    $query->select([
                        'id',
                        'product_id',
                        'name',
                        'sku',
                        'price',
                        'sale_price',
                        'stock_quantity',
                        'manage_stock',
                        'is_active',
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
                        'id',
                        'name',
                        'sku',
                        'price',
                        'sale_price',
                        'product_type',
                        'stock_quantity',
                        'manage_stock',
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
                            'id',
                            'product_id',
                            'name',
                            'sku',
                            'price',
                            'sale_price',
                            'stock_quantity',
                            'manage_stock',
                            'is_active',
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
                            'id',
                            'product_id',
                            'name',
                            'sku',
                            'price',
                            'sale_price',
                            'stock_quantity',
                            'manage_stock',
                            'is_active',
                        ]);
                },
                'variants.attributeValues',
            ])
            ->select([
                'id',
                'category_id',
                'name',
                'sku',
                'price',
                'sale_price',
                'product_type',
                'stock_quantity',
                'manage_stock',
                'is_active',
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

    /**
     * Save a new checkout draft.
     */
    public function saveDraft(Request $request)
    {
        $validated = $request->validate([
            'customer_id'      => [
                'required',
                'integer',
                'exists:customers,id',
            ],
            'address_id'       => [
                'nullable',
                'integer',
            ],
            'special_discount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'items'            => [
                'required',
                'json',
            ],
        ]);

        $items = json_decode($validated['items'], true);

        if (! is_array($items) || empty($items)) {
            throw ValidationException::withMessages([
                'items' => 'Please select at least one product.',
            ]);
        }

        if (count($items) > 100) {
            throw ValidationException::withMessages([
                'items' => 'You cannot add more than 100 items.',
            ]);
        }

        $customer = Customer::findOrFail(
            $validated['customer_id']
        );

        // Validate that the address belongs to this customer.
        if (! empty($validated['address_id'])) {
            $addressExists = $customer->addresses()
                ->whereKey($validated['address_id'])
                ->exists();

            if (! $addressExists) {
                throw ValidationException::withMessages([
                    'address_id' => 'Invalid customer address.',
                ]);
            }
        }

        $telecallerId = Auth::guard('telecaller')->id();

        if (! $telecallerId) {
            abort(403, 'Telecaller authentication required.');
        }

        $checkout = DB::transaction(function () use (
            $items,
            $customer,
            $validated,
            $telecallerId
        ) {
            $checkoutItems = [];
            $subtotal      = 0;

            foreach ($items as $index => $item) {
                $itemValidator = validator($item, [
                    'product_id'         => [
                        'required',
                        'integer',
                        'exists:products,id',
                    ],
                    'product_variant_id' => [
                        'nullable',
                        'integer',
                    ],
                    'quantity'           => [
                        'required',
                        'integer',
                        'min:1',
                        'max:999',
                    ],
                    'source'             => [
                        'required',
                        'in:cart,wishlist,manual',
                    ],
                ]);

                if ($itemValidator->fails()) {
                    throw ValidationException::withMessages([
                        "items.{$index}" => $itemValidator->errors()->all(),
                    ]);
                }

                $product = Product::query()
                    ->whereKey($item['product_id'])
                    ->where('is_active', true)
                    ->first();

                if (! $product) {
                    throw ValidationException::withMessages([
                        "items.{$index}" => 'Product is unavailable.',
                    ]);
                }

                $variant = null;

                if (! empty($item['product_variant_id'])) {
                    $variant = ProductVariant::query()
                        ->whereKey($item['product_variant_id'])
                        ->where('product_id', $product->id)
                        ->where('is_active', true)
                        ->first();

                    if (! $variant) {
                        throw ValidationException::withMessages([
                            "items.{$index}" => 'Invalid or unavailable variation.',
                        ]);
                    }
                }

                // Prevent selecting a variable product without a variation.
                if (
                    ! $variant &&
                    $product->variants()
                    ->where('is_active', true)
                    ->exists()
                ) {
                    throw ValidationException::withMessages([
                        "items.{$index}" => 'Please select a product variation.',
                    ]);
                }

                $stockItem = $variant ?: $product;
                $quantity  = (int) $item['quantity'];

                if (
                    $stockItem->manage_stock &&
                    $stockItem->stock_quantity < $quantity
                ) {
                    throw ValidationException::withMessages([
                        "items.{$index}" =>
                        'Insufficient stock for ' . $product->name,
                    ]);
                }

                // Always calculate the price from the database.
                $unitPrice = (
                    $stockItem->sale_price !== null &&
                    $stockItem->sale_price > 0
                )
                    ? (float) $stockItem->sale_price
                    : (float) $stockItem->price;

                $lineTotal = round(
                    $unitPrice * $quantity,
                    2
                );

                $subtotal += $lineTotal;

                $checkoutItems[] = [
                    'product_id'         => $product->id,
                    'product_variant_id' => $variant?->id,
                    'product_name'       => $product->name,
                    'variant_name'       => $variant?->name,
                    'sku'                => $variant?->sku ?? $product->sku,
                    'source'             => $item['source'],
                    'unit_price'         => $unitPrice,
                    'quantity'           => $quantity,
                    'line_total'         => $lineTotal,
                ];
            }

            $subtotal = round($subtotal, 2);

            $discount = round(
                (float) ($validated['special_discount'] ?? 0),
                2
            );

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'special_discount' =>
                    'Discount cannot exceed subtotal.',
                ]);
            }

            $total = round($subtotal - $discount, 2);

            $checkout = TelecallerCheckout::create([
                'customer_id'     => $customer->id,
                'telecaller_id'   => $telecallerId,

                // Legacy required column.
                // Payment links will be implemented separately.
                'token_hash'      => hash(
                    'sha256',
                    Str::random(64)
                ),

                'address_id'      => $validated['address_id'] ?? null,

                'subtotal'        => $subtotal,
                'discount'        => $discount,
                'shipping_charge' => 0,
                'tax_amount'      => 0,
                'total_amount'    => $total,

                'discount_type'   => 'fixed',
                'status'          => 'draft',
            ]);

            $checkout->items()->createMany($checkoutItems);

            return $checkout;
        });

        return redirect()
            ->route('telecaller.checkout.drafts')
            ->with('success', 'Checkout draft saved successfully.');
    }

    public function drafts()
    {
        $drafts = TelecallerCheckout::query()
            ->with([
                'customer:id,name,mobile,email',
                'items:id,telecaller_checkout_id,product_name,variant_name,quantity,line_total',
                'telecaller:id,name',
            ])
            ->where('status', 'draft')
            ->whereNull('order_id')
            ->latest('updated_at')
            ->paginate(15);

        return view('telecaller.checkout.drafts', compact('drafts'));
    }

    /**
     * Open an existing checkout draft for editing.
     */
    public function editDraft(TelecallerCheckout $checkout)
    {
        abort_unless(
            $checkout->status === 'draft' && ! $checkout->order_id,
            404
        );

        $checkout->load([
            'customer',
            'items',
            'address',
        ]);

        $addresses = $checkout->customer->addresses()
            ->orderByDesc('is_default')
            ->latest('id')
            ->get();

        // Active products with images and variations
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
                            'id',
                            'product_id',
                            'name',
                            'sku',
                            'price',
                            'sale_price',
                            'stock_quantity',
                            'manage_stock',
                            'is_active',
                        ]);
                },
                'variants.attributeValues',
            ])
            ->select([
                'id',
                'category_id',
                'name',
                'sku',
                'price',
                'sale_price',
                'product_type',
                'stock_quantity',
                'manage_stock',
                'is_active',
            ])
            ->orderBy('name')
            ->get();

        $categories = Category::query()
            ->select(['id', 'name'])
            ->withCount([
                'products as products_count' => function ($query) {
                    $query->where('is_active', true);
                },
            ])
            ->orderBy('name')
            ->get();

        return view('telecaller.checkout.edit', compact(
            'checkout',
            'addresses',
            'products',
            'categories'
        ));
    }
/**
 * Update an existing shared checkout draft.
 */
    public function updateDraft(Request $request, TelecallerCheckout $checkout)
    {
        abort_unless(
            $checkout->status === 'draft' && ! $checkout->order_id,
            404
        );

        $validated = $request->validate([
            'address_id'       => ['nullable', 'integer'],
            'special_discount' => ['nullable', 'numeric', 'min:0'],
            'items'            => ['required', 'json'],
        ]);

        $items = json_decode($validated['items'], true);

        if (! is_array($items) || empty($items) || count($items) > 100) {
            throw ValidationException::withMessages([
                'items' => 'Please select between 1 and 100 products.',
            ]);
        }

        if (! empty($validated['address_id'])) {
            $addressExists = $checkout->customer->addresses()
                ->whereKey($validated['address_id'])
                ->exists();

            if (! $addressExists) {
                throw ValidationException::withMessages([
                    'address_id' => 'Invalid customer address.',
                ]);
            }
        }

        DB::transaction(function () use ($checkout, $items, $validated) {

            $checkout = TelecallerCheckout::whereKey($checkout->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($checkout->status !== 'draft' || $checkout->order_id) {
                throw ValidationException::withMessages([
                    'checkout' => 'This checkout can no longer be edited.',
                ]);
            }

            $checkoutItems = [];
            $subtotal      = 0;

            foreach ($items as $index => $item) {

                $validator = validator($item, [
                    'product_id'         => ['required', 'integer', 'exists:products,id'],
                    'product_variant_id' => ['nullable', 'integer'],
                    'quantity'           => ['required', 'integer', 'min:1', 'max:999'],
                    'source'             => ['required', 'in:cart,wishlist,manual'],
                ]);

                if ($validator->fails()) {
                    throw ValidationException::withMessages([
                        "items.{$index}" => $validator->errors()->all(),
                    ]);
                }

                $product = Product::query()
                    ->whereKey($item['product_id'])
                    ->where('is_active', true)
                    ->first();

                if (! $product) {
                    throw ValidationException::withMessages([
                        "items.{$index}" => 'Product is unavailable.',
                    ]);
                }

                $variant = null;

                if (! empty($item['product_variant_id'])) {
                    $variant = ProductVariant::query()
                        ->whereKey($item['product_variant_id'])
                        ->where('product_id', $product->id)
                        ->where('is_active', true)
                        ->first();

                    if (! $variant) {
                        throw ValidationException::withMessages([
                            "items.{$index}" => 'Invalid product variation.',
                        ]);
                    }
                }

                if (! $variant && $product->variants()->where('is_active', true)->exists()) {
                    throw ValidationException::withMessages([
                        "items.{$index}" => 'Please select a product variation.',
                    ]);
                }

                $stockItem = $variant ?: $product;
                $quantity  = (int) $item['quantity'];

                if ($stockItem->manage_stock && $stockItem->stock_quantity < $quantity) {
                    throw ValidationException::withMessages([
                        "items.{$index}" => 'Insufficient stock for ' . $product->name,
                    ]);
                }

                $unitPrice = (
                    $stockItem->sale_price !== null &&
                    $stockItem->sale_price > 0
                )
                    ? (float) $stockItem->sale_price
                    : (float) $stockItem->price;

                $lineTotal = round($unitPrice * $quantity, 2);
                $subtotal  += $lineTotal;

                $checkoutItems[] = [
                    'product_id'         => $product->id,
                    'product_variant_id' => $variant?->id,
                    'product_name'       => $product->name,
                    'variant_name'       => $variant?->name,
                    'sku'                => $variant?->sku ?? $product->sku,
                    'source'             => $item['source'],
                    'unit_price'         => $unitPrice,
                    'quantity'           => $quantity,
                    'line_total'         => $lineTotal,
                ];
            }

            $subtotal = round($subtotal, 2);
            $discount = round((float) ($validated['special_discount'] ?? 0), 2);

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'special_discount' => 'Discount cannot exceed subtotal.',
                ]);
            }

            $checkout->update([
                'address_id'   => $validated['address_id'] ?? null,
                'subtotal'     => $subtotal,
                'discount'     => $discount,
                'total_amount' => round($subtotal - $discount, 2),
            ]);

            $checkout->paymentLinks()
                ->where('status', 'active')
                ->update([
                    'status' => 'superseded',
                ]);

            $checkout->items()->delete();
            $checkout->items()->createMany($checkoutItems);

            // Do not change telecaller_id.
            // It must continue to identify the original creator.
        });

        return redirect()
            ->route('telecaller.checkout.drafts')
            ->with('success', 'Checkout draft updated successfully.');
    }

/**
 * Generate a secure payment link for a checkout draft.
 */
    public function generatePaymentLink(TelecallerCheckout $checkout)
    {
        $telecallerId = Auth::guard('telecaller')->id();

        abort_unless($telecallerId, 403);

        $plainToken = Str::random(64);

        DB::transaction(function () use (
            $checkout,
            $telecallerId,
            $plainToken
        ) {
            $checkout = TelecallerCheckout::query()
                ->whereKey($checkout->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($checkout->status !== 'draft' || $checkout->order_id) {
                throw ValidationException::withMessages([
                    'checkout' => 'Payment link cannot be generated for this checkout.',
                ]);
            }

            // Supersede previous active links.
            $checkout->paymentLinks()
                ->where('status', 'active')
                ->update([
                    'status' => 'superseded',
                ]);

            // Create a new payment link.
            $checkout->paymentLinks()->create([
                'generated_by_telecaller_id' => $telecallerId,
                'token_hash'                 => hash('sha256', $plainToken),
                'status'                     => 'active',
                'expires_at'                 => now()->addHours(48),
            ]);
        });

        $paymentUrl = url('/checkout/payment/' . $plainToken);

        return redirect()
            ->route('telecaller.checkout.drafts.edit', $checkout->id)
            ->with('payment_link', $paymentUrl)
            ->with('success', 'Payment link generated successfully.');
    }

/**
 * Display the customer-facing checkout payment page.
 */
    public function showPaymentPage(string $token)
    {
        // Validate token format.
        if (! preg_match('/^[A-Za-z0-9]{64}$/', $token)) {
            abort(404);
        }

        // Find payment link using its SHA-256 hash.
        $paymentLink = TelecallerCheckoutPaymentLink::query()
            ->where('token_hash', hash('sha256', $token))
            ->first();

        if (! $paymentLink || $paymentLink->status !== 'active') {
            abort(404, 'This payment link is invalid or no longer active.');
        }

        // Check expiry.
        if (
            $paymentLink->expires_at &&
            $paymentLink->expires_at->isPast()
        ) {
            $paymentLink->update(['status' => 'expired']);

            abort(410, 'This payment link has expired.');
        }

        $checkout = TelecallerCheckout::query()
            ->with([
                'customer',
                'items.product.images' => function ($query) {
                    $query->orderByDesc('is_primary')
                        ->orderBy('sort_order');
                },
                'items.variant',
                'address',
            ])
            ->findOrFail($paymentLink->telecaller_checkout_id);

        // Ensure checkout is still payable.
        if ($checkout->status !== 'draft' || $checkout->order_id) {
            abort(404, 'This checkout is no longer available.');
        }

        return view('frontend.checkout.payment-link', compact(
            'checkout',
            'paymentLink'
        ));
    }

/**
 * Create Razorpay order for a public telecaller payment link.
 */
    public function createRazorpayOrder(
        Request $request,
        string $token,
        RazorpayService $razorpay
    ) {
        if (! preg_match('/^[A-Za-z0-9]{64}$/', $token)) {
            abort(404);
        }

        try {
            $result = DB::transaction(function () use ($token, $razorpay) {

                $paymentLink = TelecallerCheckoutPaymentLink::query()
                    ->where('token_hash', hash('sha256', $token))
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $paymentLink->status !== 'active' ||
                    ($paymentLink->expires_at && $paymentLink->expires_at->isPast())
                ) {
                    throw ValidationException::withMessages([
                        'payment' => 'This payment link is expired or inactive.',
                    ]);
                }

                $checkout = TelecallerCheckout::query()
                    ->whereKey($paymentLink->telecaller_checkout_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($checkout->status !== 'draft' || $checkout->order_id) {
                    throw ValidationException::withMessages([
                        'payment' => 'This checkout is no longer available.',
                    ]);
                }

                if ($checkout->total_amount <= 0) {
                    throw ValidationException::withMessages([
                        'payment' => 'Invalid checkout amount.',
                    ]);
                }

                // Reuse an existing pending Razorpay order for this link.
                $payment = Payment::query()
                    ->where(
                        'telecaller_checkout_payment_link_id',
                        $paymentLink->id
                    )
                    ->where('payment_gateway', 'razorpay')
                    ->where('status', 'pending')
                    ->latest('id')
                    ->first();

                if ($payment && $payment->gateway_order_id) {
                    return [
                        'payment'           => $payment,
                        'razorpay_order_id' => $payment->gateway_order_id,
                        'checkout'          => $checkout,
                    ];
                }

                if (! $payment) {
                    $payment = Payment::create([
                        'order_id'                            => null,
                        'telecaller_checkout_payment_link_id' => $paymentLink->id,
                        'payment_gateway'                     => 'razorpay',
                        'amount'                              => $checkout->total_amount,
                        'currency'                            => 'INR',
                        'status'                              => 'pending',
                    ]);
                }

                $razorpayOrder = $razorpay->createCheckoutOrder(
                    $checkout,
                    $payment
                );

                $payment->update([
                    'gateway_order_id' => $razorpayOrder['id'],
                    'gateway_response' => [
                        'order' => $razorpayOrder->toArray(),
                    ],
                ]);

                return [
                    'payment'           => $payment,
                    'razorpay_order_id' => $razorpayOrder['id'],
                    'checkout'          => $checkout,
                ];
            });

            return response()->json([
                'success'           => true,
                'key'               => config('services.razorpay.key_id'),
                'razorpay_order_id' => $result['razorpay_order_id'],
                'amount'            => (int) round($result['checkout']->total_amount * 100),
                'currency'          => 'INR',
                'name'              => 'Sri Devi Herbals',
                'description'       => 'Checkout payment',
                'payment_id'        => $result['payment']->id,
            ]);

        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to initiate payment. Please try again.',
            ], 500);
        }
    }

}
