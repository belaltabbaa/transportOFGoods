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
         * ✅ Middlewares عامة على api (قبل auth عادي)
         * - RequestId + SecurityHeaders
         */
        $middleware->appendToGroup('api', \App\Http\Middleware\RequestId::class);
        $middleware->appendToGroup('api', \App\Http\Middleware\SecurityHeaders::class);

        /**
         * ✅ Aliases (Spatie + Center + Audit)
         */
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,

            // ✅ Alias للمركز
            'resolve.center' => \App\Http\Middleware\ResolveCenter::class,

            // ✅ Alias للـ audit (request-level)
            'audit' => \App\Http\Middleware\AuditMiddleware::class,
        ]);

        /**
         * ✅ Group خاص بـ v1: لازم يشتغل بعد auth
         * ترتيب التنفيذ:
         * auth:sanctum -> resolve.center -> audit
         */
        $middleware->group('api.v1', [
            'auth:sanctum',
            'resolve.center',
            'audit',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // لاحقاً منوحّد أخطاء الـ API بشكل رسمي
    })
    ->create();
