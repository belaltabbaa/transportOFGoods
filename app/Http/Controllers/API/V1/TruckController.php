<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Trucks\StoreTruckRequest;
use App\Http\Requests\Api\V1\Trucks\UpdateTruckRequest;
use App\Http\Resources\TruckResource;
use App\Models\Truck;
use App\Services\TruckService;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TruckController extends Controller
{
    public function __construct(private readonly TruckService $service)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->only([
            'q',
            'type_id',
            'color_id',
            'company_id',
            'maker_id',
            'is_active',
            'license_expiry_from',
            'license_expiry_to',
            'per_page',
        ]);

        $paginator = $this->service->paginate($filters);

        // إذا بتحب eager loading خفيف:
        // $paginator->getCollection()->load(['type','color','maker','company']);

        return ApiResponse::paginated(
            $paginator,
            TruckResource::collection($paginator->items())
        );
    }

    public function store(StoreTruckRequest $request)
    {
        $centerId = (int) ($request->attributes->get('center_id') ?? 0);
        $userId   = (int) (Auth::id() ?? 0);

        $truck = $this->service->create($request->validated(), $centerId, $userId);

        return ApiResponse::created(
            new TruckResource($truck),
            ['message' => 'Truck created']
        );
    }

    public function show(Truck $truck)
    {
        return ApiResponse::data(
            new TruckResource($this->service->findOrFail($truck))
        );
    }

    public function update(UpdateTruckRequest $request, Truck $truck)
    {
        $userId = (int) (Auth::id() ?? 0);

        $truck = $this->service->update($truck, $request->validated(), $userId);

        return ApiResponse::data(
            new TruckResource($truck),
            ['message' => 'Truck updated']
        );
    }

    public function destroy(Truck $truck)
    {
        $this->service->delete($truck);

        return ApiResponse::message('Truck deleted');
    }
}