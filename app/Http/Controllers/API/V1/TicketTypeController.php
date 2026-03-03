<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\TicketTypeResource;
use App\Models\TicketType;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class TicketTypeController extends Controller
{
    public function index(Request $request)
    {
        $q    = $request->input('q');
        $char = $request->input('char');

        $query = TicketType::query()->where('is_active', true);

        if ($q) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('char', 'like', "%{$q}%");
            });
        }

        if ($char) {
            $query->where('char', $char);
        }

        $types = $query->orderBy('code')->get();

        return ApiResponse::data(TicketTypeResource::collection($types));
    }

    public function update(Request $request, TicketType $ticketType)
    {
        $data = $request->validate([
            'value'     => ['sometimes', 'nullable', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $ticketType->update($data);

        return ApiResponse::data(new TicketTypeResource($ticketType->fresh()));
    }
}
