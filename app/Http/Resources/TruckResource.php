<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TruckResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'type_id' => $this->type_id,
            'color_id' => $this->color_id,
            'company_id' => $this->company_id,
            'maker_id' => $this->maker_id,
            'center_id' => $this->center_id,

            'plate_number' => $this->plate_number,
            'plate_governorate' => $this->plate_governorate,
            'vin' => $this->vin,

            'category' => $this->category,
            'type' => $this->type,

            'nation' => $this->nation,
            'owner_name' => $this->owner_name,

            'manufacture_year' => $this->manufacture_year,
            'model' => $this->model,
            'license_expiry' => $this->license_expiry?->toDateString(),

            'is_active' => (bool) $this->is_active,

            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,

            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            // علاقات اختيارية (إذا عملت eager loading)
            'type_ref' => $this->whenLoaded('type', fn () => [
                'id' => $this->type->id,
                'name' => $this->type->name ?? null,
            ]),
            'color_ref' => $this->whenLoaded('color', fn () => [
                'id' => $this->color->id,
                'name' => $this->color->name ?? null,
            ]),
            'maker_ref' => $this->whenLoaded('maker', fn () => [
                'id' => $this->maker->id,
                'name' => $this->maker->name ?? null,
            ]),
            'company_ref' => $this->whenLoaded('company', fn () => [
                'id' => $this->company->id,
                'name' => $this->company->name ?? null,
            ]),
        ];
    }
}
