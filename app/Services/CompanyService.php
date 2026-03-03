<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class CompanyService
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $perPage = (int) ($filters['per_page'] ?? 20);
        $perPage = max(1, min($perPage, 100));

        $q = Company::query()->with(['center:id,name']);

        $this->applyFilters($q, $filters);

        return $q->orderByDesc('id')->paginate($perPage);
    }

    public function findOrFail(Company $company): Company
    {
        return $company->loadMissing(['center:id,name']);
    }

    public function create(array $data, ?int $centerIdFromContext): Company
    {
        return DB::transaction(function () use ($data, $centerIdFromContext) {
            $payload = $this->sanitizePayload($data);

            if ($centerIdFromContext !== null) {
                $payload['center_id'] = $centerIdFromContext;
            } elseif (isset($payload['center_id']) && $payload['center_id'] !== '') {
                $payload['center_id'] = (int) $payload['center_id'];
            }

            $payload['manager_name'] = trim((string) ($payload['manager_name'] ?? ''));
            $payload['phone'] = trim((string) ($payload['phone'] ?? ''));
            $payload['manager'] = trim((string) ($payload['manager'] ?? ''));
            $payload['country'] = trim((string) ($payload['country'] ?? ''));
            $payload['is_government'] = (bool) ($payload['is_government'] ?? false);
            $payload['is_active'] = array_key_exists('is_active', $payload)
                ? (bool) $payload['is_active']
                : true;

            return Company::create($payload)->fresh(['center:id,name']);
        });
    }

    public function update(Company $company, array $data, ?int $centerIdFromContext): Company
    {
        return DB::transaction(function () use ($company, $data, $centerIdFromContext) {
            $payload = $this->sanitizePayload($data);

            if ($centerIdFromContext !== null) {
                $payload['center_id'] = $centerIdFromContext;
            } elseif (array_key_exists('center_id', $payload) && $payload['center_id'] !== null && $payload['center_id'] !== '') {
                $payload['center_id'] = (int) $payload['center_id'];
            }

            foreach (['manager_name', 'phone', 'manager', 'country'] as $key) {
                if (array_key_exists($key, $payload)) {
                    $payload[$key] = trim((string) ($payload[$key] ?? ''));
                }
            }

            if (array_key_exists('is_government', $payload)) {
                $payload['is_government'] = (bool) $payload['is_government'];
            }
            if (array_key_exists('is_active', $payload)) {
                $payload['is_active'] = (bool) $payload['is_active'];
            }

            $company->update($payload);

            return $company->fresh(['center:id,name']);
        });
    }

    public function delete(Company $company): void
    {
        DB::transaction(function () use ($company) {
            $company->delete();
        });
    }

    private function applyFilters(Builder $q, array $filters): void
    {
        if (!empty($filters['q'])) {
            $search = trim((string) $filters['q']);

            $q->where(function (Builder $w) use ($search) {
                $w->where('name', 'like', "%{$search}%")
                    ->orWhere('manager_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('manager', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%");
            });
        }

        if (isset($filters['center_id']) && $filters['center_id'] !== '') {
            $q->where('center_id', (int) $filters['center_id']);
        }

        if (isset($filters['is_government']) && $filters['is_government'] !== '') {
            $isGovernment = filter_var($filters['is_government'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($isGovernment !== null) {
                $q->where('is_government', $isGovernment);
            }
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $isActive = filter_var($filters['is_active'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($isActive !== null) {
                $q->where('is_active', $isActive);
            }
        }
    }

    private function sanitizePayload(array $data): array
    {
        $allowed = [
            'center_id',
            'name',
            'manager_name',
            'phone',
            'manager',
            'country',
            'created_date',
            'is_government',
            'is_active',
        ];

        $payload = array_intersect_key($data, array_flip($allowed));

        if (isset($payload['name'])) {
            $payload['name'] = trim((string) $payload['name']);
        }

        return $payload;
    }
}
