<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Loads\StoreLoadRequest;
use App\Http\Requests\Api\V1\Loads\UpdateLoadRequest;
use App\Http\Resources\LoadResource;
use App\Models\Load;
use App\Services\LoadService;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class LoadController extends Controller
{
    public function __construct(private readonly LoadService $service)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->only([
            'state_id',
            'goods_id',
            'required_truck_type',
            'per_page',
        ]);

        $paginator = $this->service->paginate($filters);

        return ApiResponse::paginated(
            $paginator,
            LoadResource::collection($paginator->items())
        );
    }

    public function store(StoreLoadRequest $request)
    {
        $load = $this->service->create($request->validated());

        return ApiResponse::created(
            new LoadResource($load),
            ['message' => 'Load created']
        );
    }

    public function show(Load $load)
    {
        return ApiResponse::data(new LoadResource($this->service->findOrFail($load)));
    }

    public function update(UpdateLoadRequest $request, Load $load)
    {
        $load = $this->service->update($load, $request->validated());

        return ApiResponse::data(
            new LoadResource($load),
            ['message' => 'Load updated']
        );
    }

    public function updateStatus(Request $request, Load $load)
    {
        $request->validate([
            'state_id' => ['required', 'integer', 'exists:load_states,id'],
        ]);

        $load = $this->service->updateStatus($load, $request->only('state_id'));

        return ApiResponse::data(
            new LoadResource($load),
            ['message' => 'Load status updated']
        );
    }

    public function destroy(Load $load)
    {
        $this->service->delete($load);

        return ApiResponse::message('Load deleted');
    }
}
