<?php

namespace App\Http\Controllers\Api\V1\Meta;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TruckMetaController extends Controller
{
    public function __invoke(Request $request)
    {
        // بما أنها ثابتة: cache طويل
        $data = Cache::remember('meta.trucks.v1', now()->addDays(30), function () {
            return [
                'truck_types' => DB::table('truck_types')
                    ->select('id', 'name', 'description')
                    ->orderBy('name')
                    ->get(),

                'colors' => DB::table('colors')
                    ->select('id', 'name', 'code')
                    ->orderBy('name')
                    ->get(),

                'truck_makers' => DB::table('truck_makers')
                    ->select('id', 'name')
                    ->orderBy('name')
                    ->get(),
            ];
        });

        // إذا عندك Response Contract جاهز عندك بالمشروع بدّله هون
        return response()->json([
            'status' => 'ok',
            'data' => $data,
        ]);
    }
}