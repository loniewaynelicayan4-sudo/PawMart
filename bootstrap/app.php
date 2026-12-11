<?php

use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Middleware\RequireLogin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Render (and most PaaS hosts) terminate HTTPS in front of the container.
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'auth.user'  => RequireLogin::class,
            'guest.user' => RedirectIfAuthenticated::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Any database failure shows a friendly page instead of a stack trace.
        $exceptions->render(function (PDOException $e, Request $request) {
            Log::error('Database error: '.$e->getMessage());

            return response()->view('errors.database', [], 500);
        });
    })
    ->create();
