<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TelecallerAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('telecaller')->check()) {
            return redirect()->route('telecaller.login');
        }

        if (! Auth::guard('telecaller')->user()->is_active) {

            Auth::guard('telecaller')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('telecaller.login')
                ->withErrors([
                    'email' => 'Your account has been deactivated. Contact admin.',
                ]);
        }

        return $next($request);
    }
}
