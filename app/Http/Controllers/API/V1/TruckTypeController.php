<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\TruckTypeResource;
use App\Models\TruckType;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class TruckTypeController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');

        $query = TruckType::query();
        if ($q) {
            $query->where('name', 'like', "%{$q}%");
        }

        return ApiResponse::data(TruckTypeResource::collection($query->orderBy('name')->get()));
    }
}
