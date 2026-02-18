<?php

namespace App\Http\Requests\Api\V1\Trucks;

use App\Http\Requests\Api\V1\BaseApiRequest;
use Illuminate\Validation\Rule;

class UpdateTruckRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $truckId = $this->route('truck')?->id ?? null;

        return [
            'type_id' => ['sometimes', 'integer', 'exists:truck_types,id'],

            'plate_number' => ['sometimes', 'string', 'max:255'],
            'plate_governorate' => ['sometimes', 'string', 'max:255'],
            'vin' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('trucks', 'vin')->ignore($truckId),
            ],

            'category' => ['sometimes', 'string', 'max:255'],
            'type' => ['sometimes', 'string', 'max:255'],

            'color_id' => ['sometimes', 'integer', 'exists:colors,id'],
            'nation' => ['sometimes', 'string', 'max:255'],
            'owner_name' => ['sometimes', 'string', 'max:255'],

            'manufacture_year' => ['sometimes', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'model' => ['sometimes', 'string', 'max:255'],

            'license_expiry' => ['nullable', 'date'],
            'is_active' => ['sometimes', 'boolean'],

            'company_id' => ['sometimes', 'integer', 'exists:companies,id'],
            'maker_id' => ['sometimes', 'integer', 'exists:truck_makers,id'],
        ];
    }
}
