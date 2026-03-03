<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\LoadState;
use App\Support\ApiResponse;

class LoadStateController extends Controller
{
    public function index()
    {
        return ApiResponse::data(LoadState::query()->orderBy('id')->get());
    }
}
