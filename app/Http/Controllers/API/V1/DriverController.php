<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Drivers\StoreDriverRequest;
use App\Http\Requests\Api\V1\Drivers\UpdateDriverRequest;
use App\Http\Resources\DriverResource;
use App\Models\Driver;
use App\Services\DriverService;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriverController extends Controller
{
    public function __construct(private readonly DriverService $service)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->only([
            'q',
            'proof_type',
            'is_active',
            'center_id',
            'per_page',
        ]);

        $paginator = $this->service->paginate($filters);

        return ApiResponse::paginated(
            $paginator,
            DriverResource::collection($paginator->items())
        );
    }

    public function store(StoreDriverRequest $request)
    {
        $centerIdFromContext = $request->attributes->get('center_id');
        $centerId = is_numeric($centerIdFromContext) ? (int) $centerIdFromContext : null;
        $userId = (int) (Auth::id() ?? 0);

        $driver = $this->service->create($request->validated(), $centerId, $userId);

        return ApiResponse::created(
            new DriverResource($driver),
            ['message' => 'Driver created']
        );
    }

    public function lookupByCode(string $code)
    {
        $driver = $this->service->findByCodeOrFail($code);

        return ApiResponse::data(new DriverResource($driver));
    }

    public function show(Driver $driver)
    {
        return ApiResponse::data(
            new DriverResource($this->service->findOrFail($driver))
        );
    }

    public function update(UpdateDriverRequest $request, Driver $driver)
    {
        $centerIdFromContext = $request->attributes->get('center_id');
        $centerId = is_numeric($centerIdFromContext) ? (int) $centerIdFromContext : null;
        $userId = (int) (Auth::id() ?? 0);

        $driver = $this->service->update($driver, $request->validated(), $centerId, $userId);

        return ApiResponse::data(
            new DriverResource($driver),
            ['message' => 'Driver updated']
        );
    }

    public function destroy(Driver $driver)
    {
        $this->service->delete($driver);

        return ApiResponse::message('Driver deleted');
    }
}
