<?php

use App\Http\Middleware\HandleRedirects;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Đăng ký global (chạy trước cả router) để bắt được URL cũ
        // không còn route khớp -> chuyển hướng 301/302.
        $middleware->prepend(HandleRedirects::class);

        // Đặt ngôn ngữ frontend theo session (chỉ áp dụng nhóm web)
        $middleware->web(append: [
            SetLocale::class,
        ]);

        // Secure headers cho mọi response
        $middleware->append(SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
