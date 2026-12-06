<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class CustomerAuthController extends Controller
{
    // Show registration page
    public function showRegister()
    {
        return view('frontend.auth.register');
    }

    // Register customer
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:customers,email'],
            'mobile'   => ['nullable', 'string', 'max:20', 'unique:customers,mobile'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $customer = Customer::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'mobile'   => $validated['mobile'] ?? null,
            'password' => $validated['password'],
        ]);

        Auth::guard('customer')->login($customer);

        $request->session()->regenerate();
        $this->mergeGuestCart($customer);

        return redirect()
            ->intended(route('home'))
            ->with('success', 'Registration successful!');
    }

    // Show login page
    public function showLogin()
    {
        return view('frontend.auth.login');
    }

    // Customer login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('customer')->attempt([
            'email'     => $credentials['email'],
            'password'  => $credentials['password'],
            'is_active' => true,
        ], $request->boolean('remember'))) {

            $request->session()->regenerate();
            $this->mergeGuestCart(Auth::guard('customer')->user());

            return redirect()
                ->intended(route('home'))
                ->with('success', 'Welcome back!');
        }

        return back()
            ->withErrors([
                'email' => 'Invalid email or password.',
            ])
            ->onlyInput('email');
    }

    // Customer logout
    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'You have logged out successfully.');
    }

    private function mergeGuestCart(Customer $customer): void
    {
        $guestCart = session()->get('cart', []);

        if (empty($guestCart)) {
            return;
        }

        DB::transaction(function () use ($customer, $guestCart) {

            $cart = Cart::firstOrCreate([
                'customer_id' => $customer->id,
            ]);

            $cart = Cart::whereKey($cart->id)
                ->lockForUpdate()
                ->firstOrFail();

            foreach ($guestCart as $itemKey => $item) {

                if (
                    empty($item['product_id']) ||
                    ! is_numeric($item['product_id'])
                ) {
                    continue;
                }

                $quantity = min(
                    100,
                    max(1, (int) ($item['quantity'] ?? 1))
                );

                $variantId = ! empty($item['variant_id'])
                    ? $item['variant_id']
                    : null;

                $cartItem = CartItem::where('cart_id', $cart->id)
                    ->where('item_key', $itemKey)
                    ->lockForUpdate()
                    ->first();

                if ($cartItem) {

                    $cartItem->update([
                        'quantity' => min(
                            100,
                            $cartItem->quantity + $quantity
                        ),
                    ]);

                } else {

                    CartItem::create([
                        'cart_id'            => $cart->id,
                        'product_id'         => $item['product_id'],
                        'product_variant_id' => $variantId,
                        'item_key'           => $itemKey,
                        'quantity'           => $quantity,
                        'unit_price'         => $item['price'] ?? 0,
                    ]);
                }
            }
        });
    }
}
