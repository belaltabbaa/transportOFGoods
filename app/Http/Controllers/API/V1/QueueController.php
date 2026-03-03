<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use App\Support\ApiResponse;
use App\Support\CenterContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QueueController extends Controller
{
    public function index(Request $request)
    {
        $query = Queue::query()
            ->with(['truck', 'registrationTicket', 'stateRef'])
            ->orderBy('queue_index');

        if ($request->filled('state')) {
            $query->where('state', (int) $request->input('state'));
        }

        $items = $query->get()->map(fn ($q) => $this->formatItem($q));

        return ApiResponse::data($items);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'truck_id'     => ['required', 'integer', 'exists:trucks,id'],
            'regticket_id' => ['nullable', 'integer', 'exists:registration_tickets,id'],
            'state'        => ['sometimes', 'integer', 'min:1'],
        ]);

        $centerId = CenterContext::id();

        $maxIndex = Queue::query()
            ->when($centerId, fn ($q) => $q->where('center_id', $centerId))
            ->max('queue_index') ?? 0;

        $item = Queue::create([
            'truck_id'     => $data['truck_id'],
            'center_id'    => $centerId,
            'regticket_id' => $data['regticket_id'] ?? null,
            'queue_index'  => $maxIndex + 1,
            'state'        => $data['state'] ?? 2, // 2 = active
        ]);

        return ApiResponse::created($this->formatItem($item->load(['truck', 'stateRef'])));
    }

    public function updateState(Request $request)
    {
        $data = $request->validate([
            'id'    => ['required', 'integer', 'exists:queue,id'],
            'state' => ['required', 'integer', 'min:1'],
        ]);

        Queue::where('id', $data['id'])->update(['state' => $data['state']]);

        return ApiResponse::message('تم تحديث الحالة');
    }

    public function bulkState(Request $request)
    {
        $data = $request->validate([
            'ids'   => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
            'state' => ['required', 'integer', 'min:1'],
        ]);

        Queue::whereIn('id', $data['ids'])->update(['state' => $data['state']]);

        return ApiResponse::message('تم تحديث الحالات');
    }

    public function reorder(Request $request)
    {
        $data = $request->validate([
            'id'        => ['required', 'integer', 'exists:queue,id'],
            'direction' => ['required', 'string', 'in:up,down'],
        ]);

        DB::transaction(function () use ($data) {
            $item = Queue::findOrFail($data['id']);
            $centerId = $item->center_id;

            if ($data['direction'] === 'up') {
                $swap = Queue::where('center_id', $centerId)
                    ->where('queue_index', '<', $item->queue_index)
                    ->orderByDesc('queue_index')
                    ->first();
            } else {
                $swap = Queue::where('center_id', $centerId)
                    ->where('queue_index', '>', $item->queue_index)
                    ->orderBy('queue_index')
                    ->first();
            }

            if ($swap) {
                $tmp = $item->queue_index;
                $item->queue_index = $swap->queue_index;
                $swap->queue_index = $tmp;
                $item->save();
                $swap->save();
            }
        });

        return ApiResponse::message('تم تعديل الترتيب');
    }

    public function reset(Request $request)
    {
        $centerId = CenterContext::id() ?? $request->input('center_id');

        DB::transaction(function () use ($centerId) {
            $items = Queue::query()
                ->when($centerId, fn ($q) => $q->where('center_id', $centerId))
                ->orderBy('queue_index')
                ->get();

            foreach ($items as $i => $item) {
                $item->queue_index = $i + 1;
                $item->save();
            }
        });

        return ApiResponse::message('تمت إعادة الترتيب');
    }

    private function formatItem(Queue $q): array
    {
        return [
            'id'           => $q->id,
            'truck_id'     => $q->truck_id,
            'center_id'    => $q->center_id,
            'regticket_id' => $q->regticket_id,
            'queue_index'  => $q->queue_index,
            'state'        => $q->state,
            'created_at'   => $q->created_at?->toISOString(),
            'truck'        => $q->relationLoaded('truck') && $q->truck ? [
                'id'           => $q->truck->id,
                'plate_number' => $q->truck->plate_number,
                'plate_gov'    => $q->truck->plate_governorate,
                'owner_name'   => $q->truck->owner_name,
            ] : null,
        ];
    }
}
