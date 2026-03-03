<?php

namespace App\Http\Requests\Api\V1\MonitoringPoints;

use App\Http\Requests\Api\V1\BaseApiRequest;

class StoreMonitoringPointRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'governorate' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
