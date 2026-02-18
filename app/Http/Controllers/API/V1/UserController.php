<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Users\StoreUserRequest;
use App\Http\Requests\Api\V1\Users\UpdateUserRequest;
use App\Http\Requests\Api\V1\Users\UpdateUserStatusRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(private readonly UserService $service)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->only([
            'q',
            'center_id',
            'is_active',
            'per_page',
        ]);

        $paginator = $this->service->paginate($filters);

        return ApiResponse::paginated(
            $paginator,
            UserResource::collection($paginator->items())
        );
    }

    public function store(StoreUserRequest $request)
    {
        $centerIdFromContext = $request->attributes->get('center_id'); // ممكن null للمركزي
        $user = $this->service->create($request->validated(), $centerIdFromContext);

        return ApiResponse::created(
            new UserResource($user),
            ['message' => 'User created']
        );
    }

    public function show(User $user)
    {
        return ApiResponse::data(new UserResource($user));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $centerIdFromContext = $request->attributes->get('center_id');
        $user = $this->service->update($user, $request->validated(), $centerIdFromContext);

        return ApiResponse::data(
            new UserResource($user),
            ['message' => 'User updated']
        );
    }

    public function updateStatus(UpdateUserStatusRequest $request, User $user)
    {
        $user = $this->service->updateStatus($user, $request->validated());

        return ApiResponse::data(
            new UserResource($user),
            ['message' => 'User status updated']
        );
    }
}