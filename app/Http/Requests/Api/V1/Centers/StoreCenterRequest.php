<?php

namespace App\Http\Requests\Api\V1\Centers;

use App\Http\Requests\Api\V1\BaseApiRequest;

class StoreCenterRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true; // الصلاحية على الراوت (permission:centers.manage)
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'governorate' => ['required', 'string', 'max:255'],
            'admin'       => ['required', 'string', 'max:255'],
            'is_active'   => ['sometimes', 'boolean'],
        ];
    }
}