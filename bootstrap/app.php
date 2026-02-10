<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        /**
         * ✅ بما أنك API فقط: خلي RequestId + SecurityHeaders على مجموعة api
         * (مو global) حتى ما تتدخل بغير مساراتك.
         */
        $middleware->appendToGroup('api', \App\Http\Middleware\RequestId::class);
        $middleware->appendToGroup('api', \App\Http\Middleware\SecurityHeaders::class);

        /**
         * ❌ لا تضع ResolveCenter و AuditMiddleware كـ Global
         * لأنهم لازم يشتغلوا "بعد auth" داخل v1 group.
         */

        // Aliases مفيدة (Spatie + Center + Audit)
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,

            // ✅ Alias للمركز
            'resolve.center' => \App\Http\Middleware\ResolveCenter::class,

            // ✅ Alias للـ audit (request-level)
            'audit' => \App\Http\Middleware\AuditMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // لاحقاً منوحّد أخطاء الـ API بشكل رسمي
    })
    ->create();
