<?php

namespace App\Http\Requests\Api\V1\Users;

use App\Http\Requests\Api\V1\BaseApiRequest;

class UpdateUserStatusRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true; // الصلاحية على الراوت (users.suspend)
    }

    public function rules(): array
    {
        return [
            'is_active' => ['required', 'boolean'],
        ];
    }
}