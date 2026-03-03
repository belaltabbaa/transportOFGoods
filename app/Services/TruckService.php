<?php

namespace App\Services;

use App\Models\Truck;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class TruckService
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $perPage = (int) ($filters['per_page'] ?? 20);
        $perPage = max(1, min($perPage, 100));

        $q = Truck::query()->with([
            'truckType:id,name',
            'color:id,name',
            'maker:id,name',
            'company:id,name',
        ]);

        $this->applyFilters($q, $filters);

        return $q->orderByDesc('id')->paginate($perPage);
    }

    public function findOrFail(Truck $truck): Truck
    {
        return $truck->loadMissing([
            'truckType:id,name',
            'color:id,name',
            'maker:id,name',
            'company:id,name',
        ]);
    }

    public function create(array $data, int $centerId, int $userId): Truck
    {
        return DB::transaction(function () use ($data, $centerId, $userId) {
            $payload = $this->sanitizePayload($data);

            $payload['center_id'] = $centerId;
            $payload['created_by'] = $userId;
            $payload['updated_by'] = $userId;

            return Truck::create($payload)->fresh([
                'truckType:id,name',
                'color:id,name',
                'maker:id,name',
                'company:id,name',
            ]);
        });
    }

    public function update(Truck $truck, array $data, int $userId): Truck
    {
        return DB::transaction(function () use ($truck, $data, $userId) {
            $payload = $this->sanitizePayload($data);

            $payload['updated_by'] = $userId;

            $truck->update($payload);

            return $truck->fresh([
                'truckType:id,name',
                'color:id,name',
                'maker:id,name',
                'company:id,name',
            ]);
        });
    }

    public function delete(Truck $truck): void
    {
        DB::transaction(function () use ($truck) {
            $truck->delete();
        });
    }

    private function applyFilters(Builder $q, array $filters): void
    {
        if (!empty($filters['q'])) {
            $search = trim((string) $filters['q']);

            $q->where(function (Builder $w) use ($search) {
                $w->where('plate_number', 'like', "%{$search}%")
                  ->orWhere('plate_governorate', 'like', "%{$search}%")
                  ->orWhere('vin', 'like', "%{$search}%")
                  ->orWhere('owner_name', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        foreach (['type_id', 'color_id', 'company_id', 'maker_id'] as $key) {
            if (isset($filters[$key]) && $filters[$key] !== '') {
                $q->where($key, (int) $filters[$key]);
            }
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $isActive = filter_var($filters['is_active'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($isActive !== null) {
                $q->where('is_active', $isActive);
            }
        }

        if (!empty($filters['license_expiry_from'])) {
            $q->whereDate('license_expiry', '>=', $filters['license_expiry_from']);
        }

        if (!empty($filters['license_expiry_to'])) {
            $q->whereDate('license_expiry', '<=', $filters['license_expiry_to']);
        }
    }

    private function sanitizePayload(array $data): array
    {
        unset($data['center_id'], $data['created_by'], $data['updated_by'], $data['id']);

        if (isset($data['vin'])) {
            $data['vin'] = strtoupper(trim((string) $data['vin']));
        }
        if (isset($data['plate_number'])) {
            $data['plate_number'] = trim((string) $data['plate_number']);
        }
        if (isset($data['plate_governorate'])) {
            $data['plate_governorate'] = trim((string) $data['plate_governorate']);
        }
        if (isset($data['owner_name'])) {
            $data['owner_name'] = trim((string) $data['owner_name']);
        }
        if (isset($data['model'])) {
            $data['model'] = trim((string) $data['model']);
        }

        return $data;
    }
}