<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\MonitoringPoints\StoreMonitoringPointRequest;
use App\Http\Requests\Api\V1\MonitoringPoints\UpdateMonitoringPointRequest;
use App\Http\Resources\MonitoringPointResource;
use App\Models\MonitoringPoint;
use App\Services\MonitoringPointService;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class MonitoringPointController extends Controller
{
    public function __construct(private readonly MonitoringPointService $service)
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
            MonitoringPointResource::collection($paginator->items())
        );
    }

    public function store(StoreMonitoringPointRequest $request)
    {
        $point = $this->service->create($request->validated());

        return ApiResponse::created(
            new MonitoringPointResource($point),
            ['message' => 'Monitoring point created']
        );
    }

    public function show(MonitoringPoint $point)
    {
        return ApiResponse::data(new MonitoringPointResource($point));
    }

    public function update(UpdateMonitoringPointRequest $request, MonitoringPoint $point)
    {
        $point = $this->service->update($point, $request->validated());

        return ApiResponse::data(
            new MonitoringPointResource($point),
            ['message' => 'Monitoring point updated']
        );
    }

    public function destroy(MonitoringPoint $point)
    {
        $this->service->delete($point);

        return ApiResponse::message('Monitoring point deleted');
    }
}
