<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\TelecallerAuth;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin'      => AdminMiddleware::class,
            'telecaller' => TelecallerAuth::class,

        ]);

        $middleware->validateCsrfTokens(except: [
            'payu/response',
        ]);

        $middleware->redirectGuestsTo(function ($request) {

            if ($request->is('admin') || $request->is('admin/*')) {
                return route('admin.login');
            }

            if ($request->is('telecaller') || $request->is('telecaller/*')) {
                return route('telecaller.login');
            }

            return route('customer.login');

        });

    })
    ->withExceptions(function (Exceptions $exceptions): void {

    })->create();
