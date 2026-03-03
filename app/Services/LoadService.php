<?php

namespace App\Services;

use App\Models\Load;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class LoadService
{
    public function paginate(array $filters): LengthAwarePaginator
    {
        $perPage = (int) ($filters['per_page'] ?? 15);

        return Load::query()
            ->with(['goodsType', 'senderDest', 'receiverDest', 'state', 'requiredTruckType'])
            ->when(isset($filters['state_id']), fn ($q) => $q->where('state_id', $filters['state_id']))
            ->when(isset($filters['goods_id']), fn ($q) => $q->where('goods_id', $filters['goods_id']))
            ->when(isset($filters['required_truck_type']), fn ($q) => $q->where('required_truck_type', $filters['required_truck_type']))
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data): Load
    {
        $data['created_by'] = Auth::id();
        return Load::create($data);
    }

    public function findOrFail(Load $load): Load
    {
        return $load->loadMissing(['goodsType', 'senderDest', 'receiverDest', 'state', 'requiredTruckType']);
    }

    public function update(Load $load, array $data): Load
    {
        $load->update($data);
        return $load->refresh()->loadMissing(['goodsType', 'senderDest', 'receiverDest', 'state', 'requiredTruckType']);
    }

    public function updateStatus(Load $load, array $data): Load
    {
        $load->update($data);
        return $load->refresh();
    }

    public function delete(Load $load): void
    {
        $load->delete();
    }
}
