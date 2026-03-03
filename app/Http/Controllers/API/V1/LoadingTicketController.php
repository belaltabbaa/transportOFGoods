<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\LoadingTicket;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoadingTicketController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) ($request->input('per_page', 20));

        $paginator = LoadingTicket::query()
            ->with(['truck', 'driver', 'loads', 'ticketType'])
            ->when($request->filled('is_paid'), fn ($q) => $q->where('is_paid', (bool) $request->input('is_paid')))
            ->latest()
            ->paginate(min($perPage, 100));

        return ApiResponse::paginated($paginator, $paginator->items());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'truck_id'  => ['required', 'integer', 'exists:trucks,id'],
            'driver_id' => ['required', 'integer', 'exists:drivers,id'],
            'type'      => ['required', 'integer', 'exists:tickets_types,id'],
            'load_id'   => ['nullable', 'integer', 'exists:loads,id'],
            'notes'     => ['nullable', 'string'],
        ]);

        $ticket = LoadingTicket::create([
            'truck_id'  => $data['truck_id'],
            'driver_id' => $data['driver_id'],
            'user_id'   => Auth::id(),
            'type'      => $data['type'],
            'load_id'   => $data['load_id'] ?? null,
            'is_paid'   => false,
            'state'     => 1,
        ]);

        return ApiResponse::created($ticket->load(['truck', 'driver', 'ticketType']));
    }

    public function show(LoadingTicket $ticket)
    {
        return ApiResponse::data($ticket->load(['truck', 'driver', 'loads', 'ticketType']));
    }

    public function pay(Request $request, LoadingTicket $ticket)
    {
        $request->validate([
            'payment_method' => ['sometimes', 'string'],
            'notes'          => ['nullable', 'string'],
        ]);

        $ticket->update([
            'is_paid' => true,
            'paid_at' => now(),
        ]);

        return ApiResponse::data($ticket->fresh(['truck', 'driver', 'ticketType']));
    }
}
