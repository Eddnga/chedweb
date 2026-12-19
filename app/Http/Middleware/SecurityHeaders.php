<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Safe defaults for every page: no framing by other sites, no MIME sniffing, a careful referrer,
 * no camera/mic/location, and (live, over HTTPS) tell browsers to always use HTTPS.
 * The admin is also kept out of search engines and out of shared caches.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $h = $response->headers;

        $h->set('X-Frame-Options', 'SAMEORIGIN');
        $h->set('X-Content-Type-Options', 'nosniff');
        $h->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $h->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');
        $h->set('Cross-Origin-Opener-Policy', 'same-origin');
        $h->set('Content-Security-Policy', "frame-ancestors 'self'; base-uri 'self'; object-src 'none'; form-action 'self' https://wa.me https://api.whatsapp.com");
        $h->remove('X-Powered-By');

        if (app()->isProduction() && $request->isSecure()) {
            $h->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        if ($request->is('admin', 'admin/*', 'setup/*')) {
            $h->set('X-Robots-Tag', 'noindex, nofollow');
            $h->set('Cache-Control', 'no-store, private');
        }

        return $response;
    }
}
