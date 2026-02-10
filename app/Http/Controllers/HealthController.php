<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class HealthController extends Controller
{
    public function show(): JsonResponse
    {
        $dbOk = true;

        try {
            DB::select('select 1');
        } catch (\Throwable $e) {
            $dbOk = false;
        }

        return response()->json([
            'status' => 'ok',
            'db' => $dbOk ? 'ok' : 'down',
            'app' => [
                'env' => app()->environment(),
                'version' => config('app.version', null),
            ],
        ], $dbOk ? 200 : 503);
    }
}
