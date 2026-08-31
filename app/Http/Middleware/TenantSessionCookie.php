<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantSessionCookie
{
    /**
     * Override the session cookie name for tenant requests BEFORE the session
     * starts. This must run before StartSession (part of the 'web' group).
     *
     * We achieve this by prepending it to the global middleware stack via
     * bootstrap/app.php prepend(), so it fires before 'web' middleware boots
     * the session. This gives tenants a separate 'tenant_session' cookie,
     * completely isolated from the central app's 'central_session' cookie.
     *
     * Without this, logout on newhotel.localhost invalidates the same session
     * the central admin is using on localhost, logging them out too.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $centralDomains = config('tenancy.central_domains', ['127.0.0.1', 'localhost']);

        // Only override for non-central (tenant) domains
        if (! in_array($host, $centralDomains)) {
            config(['session.cookie' => 'tenant_session']);
        }

        return $next($request);
    }
}
