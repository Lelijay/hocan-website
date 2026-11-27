<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sends every plain HTTP request to HTTPS in production.
 *
 * cPanel serves the site through a proxy, so the request scheme is only
 * trustworthy once the proxy headers are trusted (see bootstrap/app.php).
 * Health checks and the gateway callbacks are exempt: M-Pesa will not follow a
 * redirect, so a 301 on the callback would silently lose payments.
 */
class ForceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('app.env') !== 'production' || $request->isSecure() || $this->isExempt($request)) {
            return $next($request);
        }

        return redirect()->secure($request->getRequestUri(), 301);
    }

    private function isExempt(Request $request): bool
    {
        return $request->is('mpesa/callback', 'paystack/webhook', 'up');
    }
}
