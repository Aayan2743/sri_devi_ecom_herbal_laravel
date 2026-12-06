<?php
namespace App\Http\Controllers\Telecaller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('telecaller')->check()) {
            return redirect()->route('telecaller.dashboard');
        }

        return view('telecaller.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Prevent inactive accounts from logging in.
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
