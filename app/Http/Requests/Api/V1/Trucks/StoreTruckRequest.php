<?php

namespace App\Http\Requests\Api\V1\Trucks;

use App\Http\Requests\Api\V1\BaseApiRequest;

class StoreTruckRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true; // الصلاحيات على الراوت (Spatie)
    }

    public function rules(): array
    {
        return [
            'type_id' => ['required', 'integer', 'exists:truck_types,id'],

            'plate_number' => ['required', 'string', 'max:255'],
            'plate_governorate' => ['required', 'string', 'max:255'],
            'vin' => ['nullable', 'string', 'max:255', 'unique:trucks,vin'],

            'category' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:255'],

            'color_id' => ['nullable', 'integer', 'exists:colors,id'],
            'nation' => ['nullable', 'string', 'max:255'],
            'owner_name' => ['nullable', 'string', 'max:255'],

            'manufacture_year' => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'model' => ['nullable', 'string', 'max:255'],

            'license_expiry' => ['nullable', 'date'],
            'is_active' => ['sometimes', 'boolean'],

            'company_id' => ['required', 'integer', 'exists:companies,id'],
            'maker_id' => ['nullable', 'integer', 'exists:truck_makers,id'],
        ];
    }
}
