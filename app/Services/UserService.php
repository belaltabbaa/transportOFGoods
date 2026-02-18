<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $perPage = (int) ($filters['per_page'] ?? 20);
        $perPage = max(1, min($perPage, 100));

        $q = User::query();

        $this->applyFilters($q, $filters);

        return $q->orderByDesc('id')->paginate($perPage);
    }

    public function create(array $data, mixed $centerIdFromContext): User
    {
        return DB::transaction(function () use ($data, $centerIdFromContext) {
            $payload = $this->sanitizePayload($data);

            // center_id: إذا نحن ضمن مركز => نفرض center_id من الـ context
            if ($centerIdFromContext !== null && $centerIdFromContext !== '') {
                $payload['center_id'] = (int) $centerIdFromContext;
            } else {
                // مركزي: يسمح null أو قيمة
                $payload['center_id'] = array_key_exists('center_id', $payload) && $payload['center_id'] !== ''
                    ? (int) $payload['center_id']
                    : null;
            }

            // roles
            $roles = $payload['roles'] ?? [];
            unset($payload['roles']);

            // password عندك cast = hashed => خليه plain وLaravel بيهشّه تلقائيًا
            $user = User::create($payload);

            if (!empty($roles)) {
                $user->syncRoles($roles);
            }

            return $user->fresh();
        });
    }

    public function update(User $user, array $data, mixed $centerIdFromContext): User
    {
        return DB::transaction(function () use ($user, $data, $centerIdFromContext) {
            $payload = $this->sanitizePayload($data);

            // center_id
            if (array_key_exists('center_id', $payload)) {
                if ($centerIdFromContext !== null && $centerIdFromContext !== '') {
                    $payload['center_id'] = (int) $centerIdFromContext;
                } else {
                    $payload['center_id'] = $payload['center_id'] !== '' && $payload['center_id'] !== null
                        ? (int) $payload['center_id']
                        : null;
                }
            }

            // password (nullable): إذا إجت فاضية من الفرونت منلغيها
            if (array_key_exists('password', $payload)) {
                if ($payload['password'] === null || $payload['password'] === '') {
                    unset($payload['password']);
                }
            }

            // roles
            $roles = $payload['roles'] ?? null;
            unset($payload['roles']);

            $user->update($payload);

            if (is_array($roles)) {
                $user->syncRoles($roles);
            }

            return $user->fresh();
        });
    }

    public function updateStatus(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            $user->update([
                'is_active' => (bool) $data['is_active'],
            ]);

            return $user->fresh();
        });
    }

    // -------------------------
    // Helpers
    // -------------------------

    private function applyFilters(Builder $q, array $filters): void
    {
        if (!empty($filters['q'])) {
            $search = trim((string) $filters['q']);

            $q->where(function (Builder $w) use ($search) {
                $w->where('username', 'like', "%{$search}%")
                  ->orWhere('acc_name', 'like', "%{$search}%");
            });
        }

        // مفيد للمركزي (وإذا CenterScope شغال رح يفلتر لحاله ضمن المركز)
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
            'username',
            'password',
            'acc_name',
            'is_active',
            'roles',
        ];

        return array_intersect_key($data, array_flip($allowed));
    }
}