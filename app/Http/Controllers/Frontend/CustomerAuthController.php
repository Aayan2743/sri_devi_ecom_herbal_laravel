<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\CustomerLoginOtp;
use App\Services\Way2ChatsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class CustomerAuthController extends Controller
{
    // Show registration page
    public function showRegister()
    {
        return view('frontend.auth.register');
    }

    // Register customer

    public function register(
        Request $request,
        Way2ChatsService $way2Chats
    ) {
        $validated = $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'mobile' => ['required', 'regex:/^[0-9]{10}$/', 'unique:customers,mobile'],
            'email'  => ['nullable', 'email', 'max:255', 'unique:customers,email'],
        ]);

        $mobile = $validated['mobile'];

        $existingOtp = CustomerLoginOtp::where('mobile', $mobile)
            ->where('purpose', 'register')
            ->first();

        if (
            $existingOtp &&
            $existingOtp->last_sent_at &&
            $existingOtp->last_sent_at->gt(now()->subSeconds(60))
        ) {
            return back()
                ->withErrors(['mobile' => 'Please wait 60 seconds before requesting another OTP.'])
                ->withInput();
        }

        $otp = (string) random_int(100000, 999999);

        try {
            $way2Chats->sendOtp('91' . $mobile, $otp);

            CustomerLoginOtp::updateOrCreate(
                [
                    'mobile'  => $mobile,
                    'purpose' => 'register',
                ],
                [
                    'name'         => $validated['name'],
                    'email'        => $validated['email'] ?? null,
                    'otp_hash'     => Hash::make($otp),
                    'expires_at'   => now()->addMinutes(5),
                    'verified_at'  => null,
                    'attempts'     => 0,
                    'last_sent_at' => now(),
                ]
            );

            return back()
                ->with('registration_otp_sent', true)
                ->with('registration_mobile', $mobile)
                ->with('registration_name', $validated['name'])
                ->with('registration_email', $validated['email'] ?? '');

        } catch (\Throwable $e) {
            Log::error('Registration OTP sending failed', [
                'message' => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['mobile' => 'Unable to send registration OTP. Please try again.'])
                ->withInput();
        }
    }

    public function verifyRegistrationOtp(Request $request)
    {
        $validated = $request->validate([
            'mobile' => ['required', 'regex:/^[0-9]{10}$/'],
            'otp'    => ['required', 'digits:6'],
        ]);

        $mobile = $validated['mobile'];

        try {
            $customer = DB::transaction(function () use ($mobile, $validated) {

                $otpRecord = CustomerLoginOtp::where('mobile', $mobile)
                    ->where('purpose', 'register')
                    ->lockForUpdate()
                    ->first();

                if (! $otpRecord || $otpRecord->expires_at->isPast()) {
                    throw new \RuntimeException(
                        'Registration OTP expired. Please request a new OTP.'
                    );
                }

                if ($otpRecord->attempts >= 5) {
                    throw new \RuntimeException(
                        'Maximum OTP attempts reached. Please request a new OTP.'
                    );
                }

                $otpRecord->increment('attempts');

                Log::info('Registration OTP verification check', [
                    'mobile'            => $mobile,
                    'record_found'      => true,
                    'purpose'           => $otpRecord->purpose,
                    'hash_format_valid' => str_starts_with($otpRecord->otp_hash, '$2y$'),
                    'expires_at'        => $otpRecord->expires_at,
                    'otp_length'        => strlen($validated['otp']),
                ]);
                if (! Hash::check($validated['otp'], $otpRecord->otp_hash)) {
                    throw new \RuntimeException('Invalid OTP. Please try again.');
                }

                if (Customer::where('mobile', $mobile)->exists()) {
                    throw new \RuntimeException(
                        'An account already exists with this mobile number. Please login.'
                    );
                }

                if (
                    $otpRecord->email &&
                    Customer::where('email', $otpRecord->email)->exists()
                ) {
                    throw new \RuntimeException(
                        'An account already exists with this email address.'
                    );
                }

                $customer = Customer::create([
                    'name'      => $otpRecord->name,
                    'mobile'    => $otpRecord->mobile,
                    'email'     => $otpRecord->email,
                    'password'  => null,
                    'is_active' => true,
                ]);

                $otpRecord->delete();

                return $customer;
            });

            Auth::guard('customer')->login($customer);

            $request->session()->regenerate();

            $this->mergeGuestCart($customer);

            return redirect()
                ->intended(route('home'))
                ->with('success', 'Your Sri Devi Herbals account has been created successfully!');

        } catch (\RuntimeException $e) {
            return back()
                ->withErrors(['otp' => $e->getMessage()])
                ->with('registration_otp_sent', true)
                ->with('registration_mobile', $mobile);
        }
    }

    // Show login page
    public function showLogin()
    {
        return view('frontend.auth.login');
    }

    // Customer login

    public function login(Request $request)
    {
        $validated = $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $login = trim($validated['login']);

        $field = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'mobile';

        $credentials = [
            $field      => $login,
            'password'  => $validated['password'],
            'is_active' => true,
        ];

        if (Auth::guard('customer')->attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            $request->session()->regenerate();

            $this->mergeGuestCart(
                Auth::guard('customer')->user()
            );

            return redirect()
                ->intended(route('home'))
                ->with('success', 'Welcome back!');
        }

        return back()
            ->withErrors([
                'login' => 'Invalid email/mobile or password.',
            ])
            ->onlyInput('login');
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

    public function sendOtp(
        Request $request,
        Way2ChatsService $way2Chats
    ) {
        $validated = $request->validate([
            'mobile' => ['required', 'regex:/^[0-9]{10}$/'],
        ]);

        $mobile = $validated['mobile'];

        // Only existing active customers can log in.
        $customer = Customer::where('mobile', $mobile)
            ->where('is_active', true)
            ->first();

        if (! $customer) {
            return back()->withErrors([
                'mobile' => 'No active customer account found with this mobile number.',
            ])->withInput();
        }

        $existingOtp = CustomerLoginOtp::where('mobile', $mobile)
            ->first();

        // Resend cooldown: 60 seconds.
        if (
            $existingOtp &&
            $existingOtp->last_sent_at &&
            $existingOtp->last_sent_at->gt(now()->subSeconds(60))
        ) {
            return back()->withErrors([
                'mobile' => 'Please wait 60 seconds before requesting another OTP.',
            ])->withInput();
        }

        // Generate a secure six-digit OTP.
        $otp = (string) random_int(100000, 999999);

        try {
            // Send OTP through Way2Chats.
            $way2Chats->sendOtp('91' . $mobile, $otp);

            // Store only the hashed OTP.
            CustomerLoginOtp::updateOrCreate(
                ['mobile' => $mobile],
                [
                    'otp_hash'     => Hash::make($otp),
                    'expires_at'   => now()->addMinutes(5),
                    'verified_at'  => null,
                    'attempts'     => 0,
                    'last_sent_at' => now(),
                ]
            );

            return back()
                ->with('otp_sent', 'OTP sent successfully to your WhatsApp number.')
                ->with('otp_mobile', $mobile);

        } catch (\Throwable $e) {

            report($e);

            return back()->withErrors([
                'mobile' => 'Unable to send OTP. Please try again later.',
            ])->withInput();
        }
    }

    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'mobile' => ['required', 'regex:/^[0-9]{10}$/'],
            'otp'    => ['required', 'digits:6'],
        ]);

        $mobile = $validated['mobile'];

        $otpRecord = CustomerLoginOtp::where('mobile', $mobile)
            ->first();

        if (! $otpRecord || $otpRecord->expires_at->isPast()) {
            return back()->withErrors([
                'otp' => 'OTP expired. Please request a new OTP.',
            ])->withInput();
        }

        if ($otpRecord->verified_at) {
            return back()->withErrors([
                'otp' => 'This OTP has already been used.',
            ])->withInput();
        }

        if ($otpRecord->attempts >= 5) {
            return back()->withErrors([
                'otp' => 'Maximum verification attempts reached. Request a new OTP.',
            ])->withInput();
        }

        // Increment attempts before checking the OTP.
        $otpRecord->increment('attempts');

        if (! Hash::check($validated['otp'], $otpRecord->otp_hash)) {
            return back()->withErrors([
                'otp' => 'Invalid OTP. Please try again.',
            ])->withInput();
        }

        $customer = Customer::where('mobile', $mobile)
            ->where('is_active', true)
            ->first();

        if (! $customer) {
            return back()->withErrors([
                'mobile' => 'Customer account is unavailable.',
            ])->withInput();
        }

        // Log in using the existing customer guard.
        Auth::guard('customer')->login($customer);

        $request->session()->regenerate();

        // Preserve existing guest cart functionality.
        $this->mergeGuestCart($customer);

        // OTP cannot be reused.
        $otpRecord->delete();

        return redirect()
            ->intended(route('home'))
            ->with('success', 'WhatsApp OTP login successful!');
    }

}
