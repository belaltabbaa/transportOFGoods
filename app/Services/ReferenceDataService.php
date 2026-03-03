<?php

namespace App\Services;

use App\Models\Color;
use App\Models\TruckMaker;
use App\Models\TruckType;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class ReferenceDataService
{
    public function paginateColors(array $filters = []): LengthAwarePaginator
    {
        $q = Color::query();

        if (!empty($filters['q'])) {
            $search = trim((string) $filters['q']);
            $q->where(function (Builder $w) use ($search) {
                $w->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        return $q->orderBy('name')->paginate($this->resolvePerPage($filters));
    }

    public function paginateTruckTypes(array $filters = []): LengthAwarePaginator
    {
        $q = TruckType::query();

        if (!empty($filters['q'])) {
            $search = trim((string) $filters['q']);
            $q->where(function (Builder $w) use ($search) {
                $w->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $q->orderBy('name')->paginate($this->resolvePerPage($filters));
    }

    public function paginateTruckMakers(array $filters = []): LengthAwarePaginator
    {
        $q = TruckMaker::query();

        if (!empty($filters['q'])) {
            $search = trim((string) $filters['q']);
            $q->where('name', 'like', "%{$search}%");
        }

        return $q->orderBy('name')->paginate($this->resolvePerPage($filters));
    }

    private function resolvePerPage(array $filters): int
    {
        $perPage = (int) ($filters['per_page'] ?? 200);
        return max(1, min($perPage, 500));
    }
}
