<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     *
     * After login, send tenant users to the tenant dashboard and central users
     * to the central dashboard. Using url('/dashboard') keeps the redirect on
     * the current host so it always hits the right app.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // redirect()->intended() falls back to the given URL when no intended
        // URL is stored. url('/dashboard') builds an absolute URL on the current
        // host, so a tenant subdomain lands on the tenant dashboard and the
        // central domain lands on the central dashboard — never a cross-app jump.
        return redirect()->intended(url('/dashboard'));
    }

    /**
     * Destroy an authenticated session.
     *
     * After logout, always redirect to the current host's /login page so the
     * user can log back in immediately. Never send a tenant user to the central
     * app, and never send them to the public hotel landing page.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // url('/login') stays on the current host — tenant subdomains land on
        // their own login page, the central app lands on its own login page.
        return redirect(url('/login'));
    }
}
