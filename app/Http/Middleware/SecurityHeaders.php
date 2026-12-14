<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Security headers for every web response.
 *
 * The Content-Security-Policy has to allow the inline styles and scripts the
 * existing Blade templates use, plus Paystack's checkout script, otherwise the
 * donate page stops working. Everything else is locked to the site itself.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');

        $response->headers->set('Content-Security-Policy', implode('; ', [
            "default-src 'self'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
            "img-src 'self' data: https:",
            "font-src 'self' data:",
            "style-src 'self' 'unsafe-inline'",
            "script-src 'self' 'unsafe-inline' https://js.paystack.co https://www.paypal.com https://www.sandbox.paypal.com",
            "connect-src 'self' https:",
            // PayPal renders its button and the approval popup in its own frames.
            "frame-src https://www.paypal.com https://www.sandbox.paypal.com",
            "form-action 'self' https://www.paypal.com https://www.sandbox.paypal.com",
            "object-src 'none'",
        ]));

        // Only send HSTS over HTTPS; on plain HTTP it would be ignored anyway
        // and it could lock a development host out of its own server.
        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
