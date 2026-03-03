<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'center_id' => $this->center_id,

            'name' => $this->name,
            'manager_name' => $this->manager_name,
            'phone' => $this->phone,
            'manager' => $this->manager,
            'country' => $this->country,

            'is_government' => (bool) $this->is_government,
            'is_active' => (bool) $this->is_active,

            'created_date' => $this->created_date?->toDateString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            'center_ref' => $this->whenLoaded('center', fn () => [
                'id' => $this->center->id,
                'name' => $this->center->name ?? null,
            ]),
        ];
    }
}
