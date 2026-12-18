<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $cspNonce = base64_encode(random_bytes(16));
        $request->attributes->set('csp_nonce', $cspNonce);
        $response = $next($request);
        $viteDevSources = app()->environment(['local', 'testing']) ? ' http://localhost:5173 http://127.0.0.1:5173' : '';
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->headers->set('Content-Security-Policy', implode('; ', [
            "default-src 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors 'none'",
            "script-src 'self' 'nonce-{$cspNonce}' https://embed.tawk.to https://*.tawk.to https://www.google.com/recaptcha/ https://www.gstatic.com/recaptcha/ https://www.recaptcha.net/recaptcha/".$viteDevSources,
            "style-src 'self' 'unsafe-inline' https: https://*.tawk.to".$viteDevSources,
            "style-src-attr 'unsafe-inline'",
            "img-src 'self' data: blob: https: tawk.link https://*.tawk.to",
            "font-src 'self' data: https: https://*.tawk.to",
            "connect-src 'self' ws: wss: https://*.tawk.to https://www.google.com/recaptcha/ https://www.gstatic.com/recaptcha/ https://www.recaptcha.net/recaptcha/".$viteDevSources,
            "frame-src 'self' https://*.flutterwave.com https://*.tawk.to https://www.google.com/recaptcha/ https://www.gstatic.com/recaptcha/ https://www.recaptcha.net/recaptcha/",
            "form-action 'self' https://*.flutterwave.com https://*.tawk.to",
        ]));
        $noStoreSurface = $request->routeIs([
            'login',
            'register',
            'password.*',
            'verification.*',
            'auth.google.*',
            'account.*',
            'admin.*',
        ]) || $request->is('reset-password/*');
        if ($noStoreSurface || ($request->user() && ($request->is('account') || $request->is('account/*') || $request->is('admin') || $request->is('admin/*') || $request->is('checkout/*') || $request->is('payments/*') || $request->is('downloads/*')))) {
            $response->headers->set('Cache-Control', 'private, no-store, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
        }
        if ($request->routeIs([
            'home',
            'digital-systems',
            'digital-software.*',
            'development',
            'studio',
            'creative-studio*',
            'forex-academy',
            'learn*',
            'courses*',
            'tools*',
            'journal*',
            'blog*',
            'about',
            'contact',
            'student-of-money',
            'legal',
            'cookie-policy',
            'faqs',
            'pages.show',
        ])) {
            // CMS pages must revalidate after an administrator publishes an edit.
            // Hashed assets remain cacheable; only dynamic HTML is revalidated.
            $response->headers->set('Cache-Control', 'no-cache, must-revalidate');
        }
        if ($request->isSecure() || config('security.force_hsts', false)) $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');

        return $response;
    }
}
