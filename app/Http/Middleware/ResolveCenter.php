<?php

namespace App\Http\Middleware;

use App\Models\Center;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class ResolveCenter
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        $userCenterId = null;
        if ($user && !empty($user->center_id)) {
            $userCenterId = (int) $user->center_id;
        }

        // ✅ Global endpoints: لا تتطلب Center Header
        // ملاحظة: request->is() يستخدم المسار بدون الدومين، مثل: api/v1/centers
        if (
            $request->is('api/v1/auth/*') ||
            $request->is('api/v1/health') ||
            $request->is('api/v1/centers') ||
            $request->is('api/v1/centers/*')
        ) {
            // لو المستخدم مرتبط بمركز، نثبت مركزه (بدون override)
            // ولو super_admin أو غير مسجل، بتكون null (global)
            $request->attributes->set('center_id', $userCenterId);
            return $next($request);
        }

        $headerName = (string) config('center.header_name', 'X-Center-Id');
        $headerValue = $request->header($headerName);

        $headerCenterId = null;
        if ($headerValue !== null && $headerValue !== '') {
            if (!ctype_digit((string) $headerValue)) {
                return response()->json([
                    'message' => "Invalid {$headerName} header.",
                ], 422);
            }
            $headerCenterId = (int) $headerValue;
        }

        // 1) مستخدم عادي مرتبط بمركز: ممنوع يعمل override
        if ($userCenterId !== null) {
            if ($headerCenterId !== null && $headerCenterId !== $userCenterId) {
                return response()->json([
                    'message' => 'Center override is not allowed.',
                ], 403);
            }

            $request->attributes->set('center_id', $userCenterId);
            return $next($request);
        }

        // 2) مستخدم center_id = null: يجب أن يكون super_admin حتى لا يحدث تسريب
        $isSuperAdmin = false;
        if ($user) {
            if (method_exists($user, 'hasRole')) {
                $isSuperAdmin = $user->hasRole('super_admin');
            } else {
                $isSuperAdmin = (($user->role ?? null) === 'super_admin');
            }
        }

        if (!$isSuperAdmin) {
            return response()->json([
                'message' => 'Center context is missing for this account.',
            ], 403);
        }

        // 3) super_admin مع هيدر: نثبت المركز بعد التحقق من وجوده
        if ($headerCenterId !== null) {
            $exists = Center::query()->whereKey($headerCenterId)->exists();
            if (!$exists) {
                return response()->json([
                    'message' => 'Center not found.',
                ], 404);
            }

            $request->attributes->set('center_id', $headerCenterId);
            return $next($request);
        }

        // 4) super_admin بدون هيدر: حسب القرار (global أو header_required)
        $mode = (string) config('center.super_admin_mode', 'global');

        if ($mode === 'header_required') {
            return response()->json([
                'message' => "You must send {$headerName} header.",
            ], 422);
        }

        // global
        $request->attributes->set('center_id', null);
        return $next($request);
    }
}