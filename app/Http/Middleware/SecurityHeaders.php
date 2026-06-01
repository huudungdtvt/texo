<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Thêm các HTTP security header phòng chống clickjacking, MIME sniffing, XSS...
 * CSP chỉ áp dụng cho frontend (bỏ qua /admin để không phá Filament/Livewire).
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

        if (! $request->is('admin', 'admin/*')) {
            $csp = implode('; ', [
                "default-src 'self'",
                "img-src 'self' data: https:",
                "style-src 'self' 'unsafe-inline'",
                "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://www.googletagmanager.com",
                "font-src 'self' data:",
                "connect-src 'self' https://www.google-analytics.com",
                "frame-src 'self' https://www.google.com https://www.youtube.com",
                "object-src 'none'",
                "base-uri 'self'",
            ]);

            $response->headers->set('Content-Security-Policy', $csp);
        }

        return $response;
    }
}
