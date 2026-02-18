<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Centers\StoreCenterRequest;
use App\Http\Requests\Api\V1\Centers\UpdateCenterRequest;
use App\Http\Resources\CenterResource;
use App\Models\Center;
use App\Services\CenterService;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class CenterController extends Controller
{
    public function __construct(private readonly CenterService $service)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->only([
            'q',
            'is_active',
            'per_page',
        ]);

        $paginator = $this->service->paginate($filters);

        return ApiResponse::paginated(
            $paginator,
            CenterResource::collection($paginator->items())
        );
    }

    public function store(StoreCenterRequest $request)
    {
        $center = $this->service->create($request->validated());

        return ApiResponse::created(
            new CenterResource($center),
            ['message' => 'Center created']
        );
    }

    public function show(Center $center)
    {
        return ApiResponse::data(new CenterResource($center));
    }

    public function update(UpdateCenterRequest $request, Center $center)
    {
        $center = $this->service->update($center, $request->validated());

        return ApiResponse::data(
            new CenterResource($center),
            ['message' => 'Center updated']
        );
    }

    public function destroy(Center $center)
    {
        $this->service->delete($center);

        return ApiResponse::message('Center deleted');
    }
}