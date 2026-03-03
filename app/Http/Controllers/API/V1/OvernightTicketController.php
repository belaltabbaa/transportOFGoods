<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\OvernightTicket;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OvernightTicketController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'truck_id'  => ['required', 'integer', 'exists:trucks,id'],
            'driver_id' => ['required', 'integer', 'exists:drivers,id'],
            'type'      => ['required', 'integer', 'exists:tickets_types,id'],
            'value'     => ['nullable', 'integer', 'min:0'],
            'notes'     => ['nullable', 'string'],
        ]);

        $ticket = OvernightTicket::create([
            'truck_id'  => $data['truck_id'],
            'driver_id' => $data['driver_id'],
            'user_id'   => Auth::id(),
            'type'      => $data['type'],
            'value'     => $data['value'] ?? null,
            'notes'     => $data['notes'] ?? null,
            'is_paid'   => false,
        ]);

        return ApiResponse::created($ticket->load(['truck', 'driver', 'ticketType']));
    }

    public function pay(Request $request, OvernightTicket $ticket)
    {
        $request->validate([
            'payment_method' => ['sometimes', 'string'],
            'notes'          => ['nullable', 'string'],
        ]);

        $ticket->update([
            'is_paid' => true,
            'paid_at' => now(),
        ]);

        return ApiResponse::data($ticket->fresh());
    }
}
