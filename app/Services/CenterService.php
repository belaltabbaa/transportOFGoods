<?php

namespace App\Services;

use App\Models\Center;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class CenterService
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $perPage = (int) ($filters['per_page'] ?? 20);
        $perPage = max(1, min($perPage, 100));

        $q = Center::query();

        $this->applyFilters($q, $filters);

        return $q->orderByDesc('id')->paginate($perPage);
    }

    public function create(array $data): Center
    {
        return DB::transaction(function () use ($data) {
            $payload = $this->sanitizePayload($data);

            return Center::create($payload);
        });
    }

    public function update(Center $center, array $data): Center
    {
        return DB::transaction(function () use ($center, $data) {
            $payload = $this->sanitizePayload($data);

            $center->update($payload);

            return $center->fresh();
        });
    }
    public function delete(Center $center): void
{
    $center->delete();
}

    // -------------------------
    // Helpers
    // -------------------------

    private function applyFilters(Builder $q, array $filters): void
    {
        if (!empty($filters['q'])) {
            $search = trim((string) $filters['q']);

            $q->where(function (Builder $w) use ($search) {
                $w->where('name', 'like', "%{$search}%")
                  ->orWhere('governorate', 'like', "%{$search}%")
                  ->orWhere('admin', 'like', "%{$search}%");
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
        // مطابق للـ $fillable الموجود بالمودل
        $allowed = ['name', 'governorate', 'admin', 'is_active'];

        return array_intersect_key($data, array_flip($allowed));
    }
}