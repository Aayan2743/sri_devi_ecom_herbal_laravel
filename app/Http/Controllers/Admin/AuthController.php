<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerLoginOtp;
use App\Models\User;
use App\Services\Way2ChatsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (
            Auth::guard('web')->check() &&
            Auth::guard('web')->user()->role === 'admin'
        ) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    /*
    |--------------------------------------------------------------------------
    | Existing Password Login
    |--------------------------------------------------------------------------
    */

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('web')->attempt([
             ...$credentials,
            'role'      => 'admin',
            'is_active' => true,
        ], $request->boolean('remember'))) {

            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()
            ->withErrors([
                'email' => 'Invalid admin credentials.',
            ])
            ->onlyInput('email');
    }

    /*
    |--------------------------------------------------------------------------
    | Send Admin WhatsApp OTP
    |--------------------------------------------------------------------------
    */

    public function sendOtp(
        Request $request,
        Way2ChatsService $way2Chats
    ) {
        $validated = $request->validate([
            'mobile' => ['required', 'regex:/^[0-9]{10}$/'],
        ]);

        $mobile = $validated['mobile'];

        // Only active admin accounts can receive admin login OTP.
        $admin = User::where('mobile', $mobile)
            ->where('role', 'admin')
            ->where('is_active', true)
            ->first();

        if (! $admin) {
            return back()
                ->withErrors([
                    'mobile' => 'No active admin account found with this mobile number.',
                ])
                ->withInput()
                ->with('admin_otp_tab', true);
        }

        $existingOtp = CustomerLoginOtp::where('mobile', $mobile)
            ->where('purpose', 'admin_login')
            ->first();

        // 60-second resend restriction
        if (
            $existingOtp &&
            $existingOtp->last_sent_at &&
            $existingOtp->last_sent_at->gt(now()->subSeconds(60))
        ) {
            return back()
                ->withErrors([
                    'mobile' => 'Please wait 60 seconds before requesting another OTP.',
                ])
                ->withInput()
                ->with('admin_otp_tab', true);
        }

        $otp = (string) random_int(100000, 999999);

        try {
            // Send WhatsApp OTP
            $way2Chats->sendOtp('91' . $mobile, $otp);

            // Save hashed OTP
            CustomerLoginOtp::updateOrCreate(
                [
                    'mobile'  => $mobile,
                    'purpose' => 'admin_login',
                ],
                [
                    'otp_hash'     => Hash::make($otp),
                    'expires_at'   => now()->addMinutes(5),
                    'verified_at'  => null,
                    'attempts'     => 0,
                    'last_sent_at' => now(),
                    'name'         => null,
                    'email'        => null,
                ]
            );

            return back()
                ->with('admin_otp_sent', true)
                ->with('admin_otp_mobile', $mobile)
                ->with('admin_otp_tab', true)
                ->with('success', 'Admin login OTP sent to your WhatsApp.');

        } catch (\Throwable $e) {
            Log::error('Admin WhatsApp OTP sending failed', [
                'mobile' => $mobile,
                'error'  => $e->getMessage(),
            ]);

            return back()
                ->withErrors([
                    'mobile' => 'Unable to send OTP. Please try again later.',
                ])
                ->withInput()
                ->with('admin_otp_tab', true);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Verify Admin WhatsApp OTP
    |--------------------------------------------------------------------------
    */

    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'mobile' => ['required', 'regex:/^[0-9]{10}$/'],
            'otp'    => ['required', 'digits:6'],
        ]);

        $mobile = $validated['mobile'];

        $result = DB::transaction(function () use ($mobile, $validated) {

            $otpRecord = CustomerLoginOtp::where('mobile', $mobile)
                ->where('purpose', 'admin_login')
                ->lockForUpdate()
                ->first();

            if (! $otpRecord) {
                return ['error' => 'OTP record not found. Please request a new OTP.'];
            }

            if ($otpRecord->expires_at->isPast()) {
                return ['error' => 'OTP expired. Please request a new OTP.'];
            }

            if ($otpRecord->attempts >= 5) {
                return ['error' => 'Maximum OTP attempts reached. Please request a new OTP.'];
            }

            // Find the active admin account
            $admin = User::where('mobile', $mobile)
                ->where('role', 'admin')
                ->where('is_active', true)
                ->first();

            if (! $admin) {
                return ['error' => 'Admin account is inactive or unavailable.'];
            }

            // Increment attempts and persist even if OTP is incorrect.
            $otpRecord->attempts++;
            $otpRecord->save();

            if (! Hash::check($validated['otp'], $otpRecord->otp_hash)) {
                return ['error' => 'Invalid OTP. Please try again.'];
            }

            $otpRecord->delete();

            return ['admin' => $admin];
        });

        if (isset($result['error'])) {
            return back()
                ->withErrors(['otp' => $result['error']])
                ->with('admin_otp_sent', true)
                ->with('admin_otp_mobile', $mobile)
                ->with('admin_otp_tab', true);
        }

        Auth::guard('web')->login($result['admin']);

        $request->session()->regenerate();

        return redirect()
            ->intended(route('admin.dashboard'))
            ->with('success', 'Admin login successful!');
    }

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
