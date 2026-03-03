<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\PassTicket;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class PassTicketController extends Controller
{
    public function pay(Request $request, PassTicket $ticket)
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
