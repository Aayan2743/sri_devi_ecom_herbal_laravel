<?php
namespace App\Http\Controllers\Telecaller;

use App\Http\Controllers\Controller;
use App\Models\CustomerLoginOtp;
use App\Models\Telecaller;
use App\Services\Way2ChatsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Throwable;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('telecaller')->check()) {
            return redirect()->route('telecaller.dashboard');
        }

        return view('telecaller.auth.login');
    }

    /*
    |--------------------------------------------------------------------------
    | Existing Email / Password Login
    |--------------------------------------------------------------------------
    */

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['is_active'] = true;

        if (Auth::guard('telecaller')->attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            $request->session()->regenerate();

            $telecaller = Auth::guard('telecaller')->user();

            $telecaller->update([
                'last_login_at' => now(),
            ]);

            return redirect()->intended(
                route('telecaller.dashboard')
            );
        }

        return back()
            ->withErrors([
                'email' => 'Invalid credentials or your account is inactive.',
            ])
            ->onlyInput('email');
    }

    /*
    |--------------------------------------------------------------------------
    | Send WhatsApp OTP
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

        $telecaller = Telecaller::where('mobile', $mobile)
            ->where('is_active', true)
            ->first();

        if (! $telecaller) {
            return back()
                ->withErrors([
                    'mobile' => 'No active telecaller account found with this mobile number.',
                ])
                ->withInput();
        }

        $existingOtp = CustomerLoginOtp::where('mobile', $mobile)
            ->where('purpose', 'telecaller_login')
            ->first();

        if (
            $existingOtp &&
            $existingOtp->last_sent_at &&
            $existingOtp->last_sent_at->gt(now()->subSeconds(60))
        ) {
            return back()
                ->withErrors([
                    'mobile' => 'Please wait 60 seconds before requesting another OTP.',
                ])
                ->with('telecaller_otp_sent', true)
                ->with('telecaller_otp_mobile', $mobile);
        }

        $otp = (string) random_int(100000, 999999);

        try {
            // Send to WhatsApp with India country code.
            $way2Chats->sendOtp('91' . $mobile, $otp);

            CustomerLoginOtp::updateOrCreate(
                [
                    'mobile'  => $mobile,
                    'purpose' => 'telecaller_login',
                ],
                [
                    'otp_hash'     => Hash::make($otp),
                    'expires_at'   => now()->addMinutes(5),
                    'verified_at'  => null,
                    'attempts'     => 0,
                    'last_sent_at' => now(),
                ]
            );

            return back()
                ->with('success', 'WhatsApp OTP sent successfully.')
                ->with('telecaller_otp_sent', true)
                ->with('telecaller_otp_mobile', $mobile);

        } catch (Throwable $e) {
            report($e);

            return back()
                ->withErrors([
                    'mobile' => 'Unable to send OTP right now. Please try again.',
                ])
                ->withInput();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Verify WhatsApp OTP
    |--------------------------------------------------------------------------
    */

    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'mobile' => ['required', 'regex:/^[0-9]{10}$/'],
            'otp'    => ['required', 'digits:6'],
        ]);

        $mobile = $validated['mobile'];

        $result = DB::transaction(function () use ($validated, $mobile) {

            $otpRecord = CustomerLoginOtp::where('mobile', $mobile)
                ->where('purpose', 'telecaller_login')
                ->lockForUpdate()
                ->first();

            if (! $otpRecord) {
                return ['status' => 'missing'];
            }

            if ($otpRecord->expires_at->isPast()) {
                $otpRecord->delete();

                return ['status' => 'expired'];
            }

            if ($otpRecord->attempts >= 5) {
                return ['status' => 'limit'];
            }

            // Find the active telecaller.
            $telecaller = Telecaller::where('mobile', $mobile)
                ->where('is_active', true)
                ->first();

            if (! $telecaller) {
                return ['status' => 'inactive'];
            }

            // Save every attempt, including invalid OTP attempts.
            $otpRecord->attempts++;
            $otpRecord->save();

            if (! Hash::check($validated['otp'], $otpRecord->otp_hash)) {
                return ['status' => 'invalid'];
            }

            $otpRecord->delete();

            return [
                'status'     => 'success',
                'telecaller' => $telecaller,
            ];
        });

        if ($result['status'] !== 'success') {
            $messages = [
                'missing'  => 'OTP not found. Please request a new OTP.',
                'expired'  => 'OTP expired. Please request a new OTP.',
                'limit'    => 'Maximum OTP attempts reached. Please request a new OTP.',
                'inactive' => 'Your telecaller account is inactive.',
                'invalid'  => 'Invalid OTP. Please try again.',
            ];

            return back()
                ->withErrors([
                    'otp' => $messages[$result['status']],
                ])
                ->with('telecaller_otp_sent', true)
                ->with('telecaller_otp_mobile', $mobile);
        }

        $telecaller = $result['telecaller'];

        Auth::guard('telecaller')->login(
            $telecaller,
            $request->boolean('remember')
        );

        $request->session()->regenerate();

        $telecaller->update([
            'last_login_at' => now(),
        ]);

        return redirect()
            ->intended(route('telecaller.dashboard'))
            ->with('success', 'You have logged in successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::guard('telecaller')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('telecaller.login')
            ->with('success', 'You have logged out successfully.');
    }
}
