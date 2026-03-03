<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\RegistrationTicket;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationTicketController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) ($request->input('per_page', 20));

        $paginator = RegistrationTicket::query()
            ->with(['truck', 'driver', 'ticketType'])
            ->when($request->filled('is_paid'), fn ($q) => $q->where('is_paid', (bool) $request->input('is_paid')))
            ->latest()
            ->paginate(min($perPage, 100));

        return ApiResponse::paginated($paginator, $paginator->items());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'truck_id'         => ['required', 'integer', 'exists:trucks,id'],
            'driver_id'        => ['required', 'integer', 'exists:drivers,id'],
            'type'             => ['required', 'integer', 'exists:tickets_types,id'],
            'value'            => ['nullable', 'integer', 'min:0'],
            'is_fixed'         => ['sometimes', 'boolean'],
            'fixed_days_count' => ['nullable', 'integer', 'min:1'],
            'is_paid'          => ['sometimes', 'boolean'],
        ]);

        $ticket = RegistrationTicket::create([
            'truck_id'         => $data['truck_id'],
            'driver_id'        => $data['driver_id'],
            'user_id'          => Auth::id(),
            'type'             => $data['type'],
            'value'            => $data['value'] ?? null,
            'is_fixed'         => $data['is_fixed'] ?? false,
            'fixed_days_count' => $data['fixed_days_count'] ?? null,
            'is_paid'          => $data['is_paid'] ?? false,
            'state'            => 1,
        ]);

        return ApiResponse::created($ticket->load(['truck', 'driver', 'ticketType']));
    }

    public function show(RegistrationTicket $ticket)
    {
        return ApiResponse::data($ticket->load(['truck', 'driver', 'ticketType']));
    }

    public function pay(Request $request, RegistrationTicket $ticket)
    {
        $data = $request->validate([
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
