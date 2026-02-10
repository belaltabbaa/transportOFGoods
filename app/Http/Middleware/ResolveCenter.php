<?php

namespace App\Http\Middleware;

use App\Models\Center;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveCenter
{
    public function handle(Request $request, Closure $next): Response
    {
        $u = $request->user();

        // مركز المستخدم (إذا كان user ضمن مركز)
        $userCenterId = null;
        if ($u && isset($u->center_id) && is_numeric($u->center_id)) {
            $userCenterId = (int) $u->center_id;
        }

        // الهيدر الاختياري
        $header = $request->header('X-Center-Id');
        $headerCenterId = null;

        if (is_numeric($header)) {
            $headerCenterId = (int) $header;

            // تحقق أنه مركز موجود
            $exists = Center::query()->whereKey($headerCenterId)->exists();
            if (!$exists) {
                return response()->json([
                    'message' => 'Invalid center id',
                    'errors' => ['X-Center-Id' => ['Center not found.']],
                ], 422);
            }
        }

        /**
         * ✅ سياسة تحديد المركز:
         * - إذا userCenterId موجود => المستخدم "محكوم" بمركزه ولا يحق له override
         * - إذا userCenterId = null (مركزي غالبًا super_admin) => يسمح له يحدد عبر header
         */
        $centerId = null;

        if ($userCenterId !== null) {
            // user ضمن مركز => تجاهل أي header مختلف
            if ($headerCenterId !== null && $headerCenterId !== $userCenterId) {
                return response()->json([
                    'message' => 'Center override is not allowed',
                    'errors' => ['X-Center-Id' => ['You are not allowed to access another center.']],
                ], 403);
            }

            $centerId = $userCenterId;
        } else {
            // user مركزي (center_id = null) => يأخذ من header إن وُجد
            $centerId = $headerCenterId; // ممكن تبقى null لو ما بعت هيدر (يعني كل المراكز)
        }

        // خزّنها في request attributes
        $request->attributes->set('center_id', $centerId);

        return $next($request);
    }
}
