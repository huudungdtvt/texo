<?php

use App\Http\Middleware\HandleRedirects;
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
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
