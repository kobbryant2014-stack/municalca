<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(18));
        $request->attributes->set('csp_nonce', $nonce);

        $response = $next($request);
        $headers = $response->headers;

        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('X-Frame-Options', 'SAMEORIGIN');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'camera=(), geolocation=(), microphone=(), payment=(), usb=()');
        $headers->set('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');

        if ($request->is('admin*') || $request->is('login')) {
            $headers->set('Cache-Control', 'no-store, private, max-age=0');
            $headers->set('Pragma', 'no-cache');
        }

        if (config('security.csp_enabled') && str_contains((string) $headers->get('Content-Type'), 'text/html')) {
            $directives = [
                "default-src 'self'",
                "base-uri 'self'",
                "connect-src 'self'",
                "font-src 'self' data: https://fonts.gstatic.com",
                "form-action 'self'",
                "frame-ancestors 'self'",
                "frame-src 'self' https://www.google.com",
                "img-src 'self' data: blob: https:",
                "manifest-src 'self'",
                "object-src 'none'",
                "script-src 'self' 'nonce-{$nonce}'",
                "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
                "worker-src 'self' blob:",
            ];

            if (config('app.force_https')) {
                $directives[] = 'upgrade-insecure-requests';
            }

            $headers->set('Content-Security-Policy', implode('; ', $directives));
        }

        if ($request->isSecure() && config('security.hsts_enabled')) {
            $hsts = 'max-age='.(int) config('security.hsts_max_age', 31536000);

            if (config('security.hsts_include_subdomains')) {
                $hsts .= '; includeSubDomains';
            }

            $headers->set('Strict-Transport-Security', $hsts);
        }

        return $response;
    }
}
