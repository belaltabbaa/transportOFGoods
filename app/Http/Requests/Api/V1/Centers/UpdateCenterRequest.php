<?php

namespace App\Http\Requests\Api\V1\Centers;

use App\Http\Requests\Api\V1\BaseApiRequest;

class UpdateCenterRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true; // الصلاحية على الراوت (permission:centers.manage)
    }

    public function rules(): array
    {
        return [
            'name'        => ['sometimes', 'string', 'max:255'],
            'governorate' => ['sometimes', 'string', 'max:255'],
            'admin'       => ['sometimes', 'string', 'max:255'],
            'is_active'   => ['sometimes', 'boolean'],
        ];
    }
}