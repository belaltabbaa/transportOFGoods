<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DriverResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $fullName = trim((string) ($this->first_name . ' ' . $this->last_name));

        return [
            'id' => $this->id,
            'center_id' => $this->center_id,

            'proof_type' => $this->proof_type,
            'proof_num' => $this->proof_num,

            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'father_name' => $this->father_name,
            'mother_name' => $this->mother_name,

            'birth_date' => $this->birth_date?->toDateString(),
            'birth_place' => $this->birth_place,
            'gender' => $this->gender,
            'nationality' => $this->nationality,
            'phone' => $this->phone,

            'address_governorate' => $this->address_governorate,
            'address_city' => $this->address_city,
            'address_district' => $this->address_district,

            'identity_expiry' => $this->identity_expiry?->toDateString(),
            'is_active' => (bool) $this->is_active,

            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            // Compatibility aliases for legacy/alternate clients.
            'code' => $this->proof_num,
            'name' => $fullName !== '' ? $fullName : null,
            'national_id' => $this->proof_num,
            'license_number' => null,

            'center_ref' => $this->whenLoaded('center', fn () => [
                'id' => $this->center->id,
                'name' => $this->center->name ?? null,
            ]),
        ];
    }
}
