<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Exceptions\UnauthorizedException as SpatieUnauthorizedException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

use App\Support\ApiResponse;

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
         */
        $middleware->appendToGroup('api', \App\Http\Middleware\RequestId::class);
        $middleware->appendToGroup('api', \App\Http\Middleware\SecurityHeaders::class);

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

        // ✅ أي شيء تحت api/* دائماً JSON
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e) {
            return $request->is('api/*') || $request->expectsJson();
        });

        // 422 Validation
        $exceptions->render(function (ValidationException $e, Request $request) {
            if (!($request->is('api/*') || $request->expectsJson())) {
                return null;
            }

            return ApiResponse::validation($e->getMessage(), $e->errors());
        });

        // 401 Unauthenticated
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if (!($request->is('api/*') || $request->expectsJson())) {
                return null;
            }

            return ApiResponse::unauthorized($e->getMessage() ?: 'Unauthenticated.');
        });

        // 403 Authorization (Laravel)
        $exceptions->render(function (AuthorizationException $e, Request $request) {
            if (!($request->is('api/*') || $request->expectsJson())) {
                return null;
            }

            return ApiResponse::forbidden($e->getMessage() ?: 'Forbidden.');
        });

        // 403 Authorization (Spatie)
        $exceptions->render(function (SpatieUnauthorizedException $e, Request $request) {
            if (!($request->is('api/*') || $request->expectsJson())) {
                return null;
            }

            return ApiResponse::forbidden($e->getMessage() ?: 'Forbidden.');
        });

        // 404 Model not found
        $exceptions->render(function (ModelNotFoundException $e, Request $request) {
            if (!($request->is('api/*') || $request->expectsJson())) {
                return null;
            }

            return ApiResponse::notFound('Resource not found.');
        });

        // 404 Route not found
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if (!($request->is('api/*') || $request->expectsJson())) {
                return null;
            }

            return ApiResponse::notFound('Not Found.');
        });

        // 405 Method not allowed
        $exceptions->render(function (MethodNotAllowedHttpException $e, Request $request) {
            if (!($request->is('api/*') || $request->expectsJson())) {
                return null;
            }

            return ApiResponse::message('Method Not Allowed.', 405);
        });

        // ✅ Catch-all لباقي أخطاء HTTP (مثل 429, 503...)
        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            if (!($request->is('api/*') || $request->expectsJson())) {
                return null;
            }

            $status = $e->getStatusCode();
            $message = $e->getMessage();

            if ($message === null || $message === '') {
                $message = match ($status) {
                    429 => 'Too Many Requests.',
                    503 => 'Service Unavailable.',
                    default => 'Request failed.',
                };
            }

            return ApiResponse::message($message, $status);
        });

        // ✅ Catch-all لأي Exception (500)
        $exceptions->render(function (Throwable $e, Request $request) {
            if (!($request->is('api/*') || $request->expectsJson())) {
                return null;
            }

            $message = config('app.debug') ? ($e->getMessage() ?: 'Server Error.') : 'Server Error.';

            return ApiResponse::message($message, 500);
        });
    })
    ->create();
