<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\WorkingTicket;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkingTicketController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) ($request->input('per_page', 20));

        $paginator = WorkingTicket::query()
            ->with(['truck', 'driver', 'ticketType'])
            ->when($request->filled('is_paid'), fn ($q) => $q->where('is_paid', (bool) $request->input('is_paid')))
            ->latest()
            ->paginate(min($perPage, 100));

        return ApiResponse::paginated($paginator, $paginator->items());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'truck_id'   => ['required', 'integer', 'exists:trucks,id'],
            'driver_id'  => ['required', 'integer', 'exists:drivers,id'],
            'type'       => ['required', 'integer', 'exists:tickets_types,id'],
            'value'      => ['nullable', 'integer', 'min:0'],
            'expired_at' => ['nullable', 'date'],
        ]);

        $ticket = WorkingTicket::create([
            'truck_id'   => $data['truck_id'],
            'driver_id'  => $data['driver_id'],
            'user_id'    => Auth::id(),
            'type'       => $data['type'],
            'value'      => $data['value'] ?? null,
            'expired_at' => $data['expired_at'] ?? null,
            'is_paid'    => false,
        ]);

        return ApiResponse::created($ticket->load(['truck', 'driver', 'ticketType']));
    }

    public function pay(Request $request, WorkingTicket $ticket)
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
