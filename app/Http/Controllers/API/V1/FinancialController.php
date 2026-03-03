<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\LoadingTicket;
use App\Models\OvernightTicket;
use App\Models\PassTicket;
use App\Models\RegistrationTicket;
use App\Models\WorkingTicket;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class FinancialController extends Controller
{
    /**
     * GET /financial/tickets
     * يرجع قوائم التذاكر غير المسددة والمسددة مؤخراً
     */
    public function tickets(Request $request)
    {
        $unpaidLimit = (int) ($request->input('unpaid_limit', 20));
        $paidLimit   = (int) ($request->input('paid_limit', 20));

        $unpaid = $this->collectUnpaid($unpaidLimit);
        $paid   = $this->collectPaid($paidLimit);

        return ApiResponse::data(compact('unpaid', 'paid'));
    }

    /**
     * POST /financial/refund
     */
    public function refund(Request $request)
    {
        $data = $request->validate([
            'ticket_type' => ['required', 'string', 'in:registration,loading,overnight,pass,working'],
            'ticket_id'   => ['required', 'integer'],
            'reason'      => ['nullable', 'string', 'max:500'],
        ]);

        $model = $this->resolveModel($data['ticket_type']);
        $ticket = $model::findOrFail($data['ticket_id']);

        if (!$ticket->is_paid) {
            return ApiResponse::validation('بيانات غير صالحة.', [
                'ticket_id' => ['هذه التذكرة لم تُسدَّد أصلاً.'],
            ]);
        }

        $ticket->update([
            'is_paid' => false,
            'paid_at' => null,
        ]);

        return ApiResponse::message('تم استرجاع التذكرة بنجاح');
    }

    // ────────────────────────────────────────────────────────────
    // Helpers
    // ────────────────────────────────────────────────────────────

    private function resolveModel(string $type): string
    {
        return match ($type) {
            'registration' => RegistrationTicket::class,
            'loading'      => LoadingTicket::class,
            'overnight'    => OvernightTicket::class,
            'pass'         => PassTicket::class,
            'working'      => WorkingTicket::class,
        };
    }

    private function collectUnpaid(int $limit): array
    {
        $reg  = RegistrationTicket::with(['truck', 'driver'])->where('is_paid', false)->latest()->limit($limit)->get();
        $load = LoadingTicket::with(['truck', 'driver'])->where('is_paid', false)->latest()->limit($limit)->get();

        return [
            'registration' => $reg,
            'loading'      => $load,
        ];
    }

    private function collectPaid(int $limit): array
    {
        $reg  = RegistrationTicket::with(['truck', 'driver'])->where('is_paid', true)->latest('paid_at')->limit($limit)->get();
        $load = LoadingTicket::with(['truck', 'driver'])->where('is_paid', true)->latest('paid_at')->limit($limit)->get();

        return [
            'registration' => $reg,
            'loading'      => $load,
        ];
    }
}
