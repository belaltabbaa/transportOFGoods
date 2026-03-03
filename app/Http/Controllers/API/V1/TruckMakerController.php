<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\TruckMakerResource;
use App\Services\ReferenceDataService;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class TruckMakerController extends Controller
{
    public function __construct(private readonly ReferenceDataService $service)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->only(['q', 'per_page']);
        $paginator = $this->service->paginateTruckMakers($filters);

        return ApiResponse::paginated(
            $paginator,
            TruckMakerResource::collection($paginator->items())
        );
    }
}
