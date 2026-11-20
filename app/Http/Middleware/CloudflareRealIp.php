<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CloudflareRealIp
{
    /**
     * Handle an incoming request behind Cloudflare Edge Proxy & Bot Fight Mode.
     * Ensures CF-Connecting-IP, CF-Ray, and CF-Visitor are correctly processed
     * so rate limiters, session trackers, and security logs capture the real client IP.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Process CF-Connecting-IP header provided by Cloudflare Edge
        if ($request->headers->has('cf-connecting-ip')) {
            $cfIp = $request->header('cf-connecting-ip');
            if (filter_var($cfIp, FILTER_VALIDATE_IP)) {
                $request->server->set('REMOTE_ADDR', $cfIp);
            }
        }

        // 2. Process CF-Visitor scheme to enforce HTTPS detection behind SSL termination
        if ($request->headers->has('cf-visitor')) {
            $visitor = json_decode($request->header('cf-visitor'), true);
            if (is_array($visitor) && ($visitor['scheme'] ?? '') === 'https') {
                $request->server->set('HTTPS', 'on');
            }
        }

        $response = $next($request);

        // Echo CF-Ray trace ID in debug / security header if present
        if ($request->headers->has('cf-ray')) {
            $response->headers->set('X-Edge-Ray', $request->header('cf-ray'));
        }

        return $response;
    }
}
