<?php

namespace App\Http\Requests\Api\V1\Users;

use App\Http\Requests\Api\V1\BaseApiRequest;

class StoreUserRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true; // الصلاحية على الراوت
    }

    public function rules(): array
    {
        return [
            'center_id' => ['nullable', 'integer', 'exists:centers,id'],

            'username'  => ['required', 'string', 'max:255', 'unique:users,username'],
            'password'  => ['required', 'string', 'min:8', 'max:255'],
            'acc_name'  => ['required', 'string', 'max:255'],

            'is_active' => ['sometimes', 'boolean'],

            // Spatie roles (أسماء Roles)
            'roles'     => ['sometimes', 'array'],
            'roles.*'   => ['string', 'exists:roles,name'],
        ];
    }
}