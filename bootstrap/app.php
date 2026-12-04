<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*'); // chạy sau proxy HTTPS khi demo qua tunnel (GT 1.12)
        // role:artisan, role:buyer, role:admin (GT 8.2.2, docs/02)
        $middleware->alias(['role' => \App\Http\Middleware\EnsureRole::class]);
        // Tài khoản bị khóa bị đăng xuất ở lần yêu cầu kế tiếp (C01, TC04)
        $middleware->web(append: [\App\Http\Middleware\EnsureAccountActive::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
