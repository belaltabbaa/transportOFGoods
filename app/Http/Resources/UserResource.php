<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'center_id' => $this->center_id,

            'username'  => $this->username,
            'acc_name'  => $this->acc_name,
            'is_active' => (bool) $this->is_active,

            // Spatie
            'roles' => ($this->resource && method_exists($this->resource, 'getRoleNames'))
                ? $this->resource->getRoleNames()->values()->all()
                : [],

            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}