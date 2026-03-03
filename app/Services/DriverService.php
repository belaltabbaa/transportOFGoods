<?php

namespace App\Services;

use App\Models\Driver;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class DriverService
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $perPage = (int) ($filters['per_page'] ?? 20);
        $perPage = max(1, min($perPage, 100));

        $q = Driver::query()->with(['center:id,name']);

        $this->applyFilters($q, $filters);

        return $q->orderByDesc('id')->paginate($perPage);
    }

    public function findOrFail(Driver $driver): Driver
    {
        return $driver->loadMissing(['center:id,name']);
    }

    public function findByCodeOrFail(string $code): Driver
    {
        return Driver::query()
            ->where('proof_num', trim($code))
            ->with(['center:id,name'])
            ->firstOrFail();
    }

    public function create(array $data, ?int $centerIdFromContext, int $userId): Driver
    {
        return DB::transaction(function () use ($data, $centerIdFromContext, $userId) {
            $payload = $this->sanitizePayload($data);

            if ($centerIdFromContext !== null) {
                $payload['center_id'] = $centerIdFromContext;
            }

            $payload['created_by'] = $userId;
            $payload['updated_by'] = $userId;

            return Driver::create($payload)->fresh(['center:id,name']);
        });
    }

    public function update(Driver $driver, array $data, ?int $centerIdFromContext, int $userId): Driver
    {
        return DB::transaction(function () use ($driver, $data, $centerIdFromContext, $userId) {
            $payload = $this->sanitizePayload($data);

            if ($centerIdFromContext !== null) {
                $payload['center_id'] = $centerIdFromContext;
            }

            $payload['updated_by'] = $userId;

            $driver->update($payload);

            return $driver->fresh(['center:id,name']);
        });
    }

    public function delete(Driver $driver): void
    {
        DB::transaction(function () use ($driver) {
            $driver->delete();
        });
    }

    private function applyFilters(Builder $q, array $filters): void
    {
        if (!empty($filters['q'])) {
            $search = trim((string) $filters['q']);

            $q->where(function (Builder $w) use ($search) {
                $w->where('proof_num', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('nationality', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['proof_type'])) {
            $q->where('proof_type', trim((string) $filters['proof_type']));
        }

        if (isset($filters['center_id']) && $filters['center_id'] !== '') {
            $q->where('center_id', (int) $filters['center_id']);
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $val = filter_var($filters['is_active'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($val !== null) {
                $q->where('is_active', $val);
            }
        }
    }

    private function sanitizePayload(array $data): array
    {
        $allowed = [
            'center_id',
            'proof_type',
            'proof_num',
            'first_name',
            'last_name',
            'father_name',
            'mother_name',
            'birth_date',
            'birth_place',
            'gender',
            'nationality',
            'phone',
            'address_governorate',
            'address_city',
            'address_district',
            'identity_expiry',
            'is_active',
        ];

        $payload = array_intersect_key($data, array_flip($allowed));

        unset($payload['created_by'], $payload['updated_by'], $payload['id']);

        foreach ([
            'proof_type',
            'proof_num',
            'first_name',
            'last_name',
            'father_name',
            'mother_name',
            'birth_place',
            'gender',
            'nationality',
            'phone',
            'address_governorate',
            'address_city',
            'address_district',
        ] as $key) {
            if (array_key_exists($key, $payload) && is_string($payload[$key])) {
                $payload[$key] = trim($payload[$key]);
            }
        }

        if (array_key_exists('center_id', $payload) && $payload['center_id'] !== null && $payload['center_id'] !== '') {
            $payload['center_id'] = (int) $payload['center_id'];
        }

        return $payload;
    }
}
