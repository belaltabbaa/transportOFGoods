<?php

namespace App\Http\Requests\Api\V1\MonitoringPoints;

use App\Http\Requests\Api\V1\BaseApiRequest;

class UpdateMonitoringPointRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'governorate' => ['sometimes', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
