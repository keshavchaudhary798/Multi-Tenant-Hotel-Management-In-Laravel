<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Prepend TenantSessionCookie so it runs BEFORE the 'web' group
        // starts the session. This gives tenant subdomains their own
        // 'tenant_session' cookie, keeping it separate from 'central_session'.
        $middleware->prepend(\App\Http\Middleware\TenantSessionCookie::class);

        $middleware->alias([
            'role'           => \App\Http\Middleware\RoleMiddleware::class,
            'tenant.session' => \App\Http\Middleware\TenantSessionCookie::class,
            // Override the framework's RedirectIfAuthenticated so that already-
            // logged-in users hitting /login are sent to url('/dashboard') on
            // the current host, not route('dashboard') which resolves to the
            // central app regardless of which subdomain the request came from.
            'guest'          => \App\Http\Middleware\RedirectIfAuthenticated::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'logout',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, $request) {
            if ($e->getStatusCode() === 419) {
                return redirect('/login')->with('error', 'Your session expired. Please login again.');
            }
        });
    })->create();
