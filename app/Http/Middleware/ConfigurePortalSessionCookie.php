<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Keep portal sessions isolated even when a host has a legacy shared-domain
 * SESSION_DOMAIN configured. A login regenerates the session ID; sharing one
 * cookie between the public, client and admin hosts makes other open tabs keep
 * a stale CSRF token and repeatedly return 419 responses.
 */
class ConfigurePortalSessionCookie
{
    public function handle(Request $request, Closure $next): Response
    {
        $suffix = $this->hostSuffix($request->getHost());

        if ($suffix) {
            config(['session.cookie' => config('session.portal_cookie_base').'-'.$suffix]);
        }

        return $next($request);
    }

    private function hostSuffix(string $host): ?string
    {
        $host = strtolower($host);
        $publicHost = strtolower((string) parse_url(config('portals.public_url'), PHP_URL_HOST));
        $clientHost = strtolower((string) parse_url(config('portals.client_url'), PHP_URL_HOST));
        $adminHost = strtolower((string) parse_url(config('portals.admin_url'), PHP_URL_HOST));

        return match (true) {
            $host === $clientHost => 'client',
            $host === $adminHost => 'admin',
            $host === $publicHost || $host === 'www.'.$publicHost => 'public',
            default => null,
        };
    }
}
