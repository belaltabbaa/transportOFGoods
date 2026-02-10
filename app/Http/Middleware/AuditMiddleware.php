<?php

namespace App\Http\Middleware;

use App\Models\Audit;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);

        /** @var Response $response */
        $response = $next($request);

        // سجّل فقط API v1 (غطّينا api/v1 و api/v1/*)
        if (!$request->is('api/v1') && !$request->is('api/v1/*')) {
            return $response;
        }

        // (اختياري) إذا بدك تمنع تسجيل GET لتخفيف حجم اللوغ
        // if (in_array(strtoupper($request->method()), ['GET', 'HEAD', 'OPTIONS'], true)) {
        //     return $response;
        // }

        $rid  = (string) ($request->attributes->get('request_id') ?? '');
        $user = $request->user();

        // ✅ center_id: يأخذه من ResolveCenter أولاً ثم fallback من user
        $centerIdAttr = $request->attributes->get('center_id');
        $centerId = is_numeric($centerIdAttr) ? (int) $centerIdAttr : null;
        if ($centerId === null && $user && isset($user->center_id) && is_numeric($user->center_id)) {
            $centerId = (int) $user->center_id;
        }

        $action = $this->inferAction($request->method());
        $event  = 'api_request.' . $action;

        $durationMs = (int) round((microtime(true) - $start) * 1000);

        // ✅ new_values نخزن فيه معلومات الطلب كـ JSON
        $newValues = [
            'request_id'   => $rid,
            'center_id'    => $centerId,
            'route'        => $request->path(),
            'method'       => $request->method(),
            'status_code'  => $response->getStatusCode(),
            'duration_ms'  => $durationMs,
        ];

        // ✅ لا تجعل الـ audit يكسر الاستجابة لو صار خطأ DB (Production-safe)
        try {
            Audit::create([
                // actor (مين نفّذ)
                'user_id'         => $user?->id,

                // الحدث
                'event'           => $event,

                // auditable (نربط الطلب بالمستخدم نفسه ككيان)
                // لأن جدول audits يفرض auditable_type/auditable_id
                'auditable_type'  => User::class,
                'auditable_id'    => (int) ($user?->id ?? 0),

                // old/new values (نخزن JSON كنص)
                'old_values'      => null,
                'new_values'      => json_encode(
                    $newValues,
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                ),

                // معلومات الشبكة/المتصفح
                'ip_address'      => $request->ip(),
                'user_agent'      => (string) $request->userAgent(),
            ]);
        } catch (\Throwable $e) {
            // intentionally ignored (لا نكسر الـ API بسبب audit)
        }

        return $response;
    }

    private function inferAction(string $method): string
    {
        $m = strtoupper($method);

        return match ($m) {
            'POST' => 'create',
            'PUT', 'PATCH' => 'update',
            'DELETE' => 'delete',
            default => 'view',
        };
    }
}
