<?php

namespace App\Services;

use App\Models\MonitoringPoint;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class MonitoringPointService
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $perPage = (int) ($filters['per_page'] ?? 20);
        $perPage = max(1, min($perPage, 100));

        $q = MonitoringPoint::query();
        $this->applyFilters($q, $filters);

        return $q->orderByDesc('id')->paginate($perPage);
    }

    public function create(array $data): MonitoringPoint
    {
        return DB::transaction(function () use ($data) {
            return MonitoringPoint::create($this->sanitizePayload($data));
        });
    }

    public function update(MonitoringPoint $point, array $data): MonitoringPoint
    {
        return DB::transaction(function () use ($point, $data) {
            $point->update($this->sanitizePayload($data));

            return $point->fresh();
        });
    }

    public function delete(MonitoringPoint $point): void
    {
        $point->delete();
    }

    private function applyFilters(Builder $q, array $filters): void
    {
        if (!empty($filters['q'])) {
            $search = trim((string) $filters['q']);
            $q->where(function (Builder $w) use ($search) {
                $w->where('name', 'like', "%{$search}%")
                    ->orWhere('governorate', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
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
        $allowed = ['name', 'governorate', 'location', 'is_active'];
        $payload = array_intersect_key($data, array_flip($allowed));

        foreach (['name', 'governorate', 'location'] as $key) {
            if (array_key_exists($key, $payload) && is_string($payload[$key])) {
                $payload[$key] = trim($payload[$key]);
            }
        }

        return $payload;
    }
}
