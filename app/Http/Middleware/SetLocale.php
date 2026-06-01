<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Đặt ngôn ngữ ứng dụng theo lựa chọn lưu trong session (frontend VI/EN).
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        if (array_key_exists($locale, locales())) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
