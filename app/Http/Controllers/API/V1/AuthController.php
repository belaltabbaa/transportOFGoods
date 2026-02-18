<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $username = $request->validated('username');
        $password = $request->validated('password');
        $device   = $request->validated('device_name') ?? 'api';

        $user = User::query()->where('username', $username)->first();

        if (!$user || !Hash::check($password, (string) $user->password)) {
            return ApiResponse::unauthorized('Invalid credentials.');
        }

        if (!$user->is_active) {
            return ApiResponse::forbidden('Account is disabled.');
        }

        $token = $user->createToken($device)->plainTextToken;

        return ApiResponse::data([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => (new UserResource($user))->resolve($request),
        ]);
    }

    public function me(Request $request)
    {
        return ApiResponse::data(new UserResource($request->user()));
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        // احذف التوكن الحالي فقط
        $user->currentAccessToken()?->delete();

        return ApiResponse::message('Logged out');
    }

    public function logoutAll(Request $request)
    {
        $request->user()->tokens()->delete();

        return ApiResponse::message('Logged out from all devices');
    }
}