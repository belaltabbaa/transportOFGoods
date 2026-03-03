<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ColorResource;
use App\Services\ReferenceDataService;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class ColorController extends Controller
{
    public function __construct(private readonly ReferenceDataService $service)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->only(['q', 'per_page']);
        $paginator = $this->service->paginateColors($filters);

        return ApiResponse::paginated(
            $paginator,
            ColorResource::collection($paginator->items())
        );
    }
}
