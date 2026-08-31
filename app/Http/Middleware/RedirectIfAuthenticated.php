<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Replaces the framework's RedirectIfAuthenticated.
 *
 * The default implementation calls route('dashboard') which resolves to the
 * central named route on localhost — sending an already-logged-in tenant user
 * to the super-admin dashboard. Instead we always redirect to url('/dashboard')
 * which stays on the current host, landing tenant users on their own dashboard
 * and central users on the central dashboard.
 */
class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // url('/dashboard') builds an absolute URL on the current host,
                // so tenant subdomains land on their own dashboard and the
                // central domain lands on the central dashboard.
                return redirect(url('/dashboard'));
            }
        }

        return $next($request);
    }
}
