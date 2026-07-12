<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // 'unsafe-inline'/'unsafe-eval' pada script-src WAJIB kekal (bukan cuma di APP_DEBUG) —
        // Alpine.js guna x-on/x-data inline expressions + Function() secara meluas di seluruh app
        // (drag-drop kalendar, toggle generator, cookie banner, dll). CSP tanpa ini akan pecahkan UI.
        $response->headers->set('Content-Security-Policy', implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval'",
            "style-src 'self' 'unsafe-inline'",
            "img-src 'self' data: https:",
            "font-src 'self' data:",
            "connect-src 'self'".(config('app.debug') ? ' ws: wss:' : ''),
            "object-src 'none'",
            "frame-ancestors 'none'",
        ]));

        return $response;
    }
}
