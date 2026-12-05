<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check authentication using default web guard
        if (! Auth::check()) {
            return redirect()->route('admin.login');
        }

        $admin = Auth::user();

        // Check admin role
        if ($admin->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        // Check account status
        if (! $admin->is_active) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->withErrors([
                    'email' => 'Your account is inactive.',
                ]);
        }

        return $next($request);
    }
}
