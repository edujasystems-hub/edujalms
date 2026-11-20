<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Injects enterprise-grade Cloudflare & OWASP recommended security headers.
     * Enforces HSTS (HTTP Strict Transport Security), Content Sniffing Prevention,
     * Clickjacking mitigation, and strict referrer policy.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // HSTS: Instruct browsers to ALWAYS connect via HTTPS for 1 year including subdomains
        if ($request->isSecure() || app()->isProduction() || config('app.force_https', false)) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        // Prevent MIME type sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Prevent clickjacking by restricting embedding to same origin
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Privacy & Referrer leak prevention
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Restrict sensitive browser APIs
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');

        // Disallow Adobe Flash / PDF cross-domain policies
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');

        return $response;
    }
}
