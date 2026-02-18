<?php

namespace App\Http\Requests\Api\V1\Users;

use App\Http\Requests\Api\V1\BaseApiRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true; // الصلاحية على الراوت
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id ?? null;

        return [
            'center_id' => ['nullable', 'integer', 'exists:centers,id'],

            'username'  => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($userId),
            ],

            'password'  => ['nullable', 'string', 'min:8', 'max:255'],
            'acc_name'  => ['sometimes', 'string', 'max:255'],

            'is_active' => ['sometimes', 'boolean'],

            'roles'     => ['sometimes', 'array'],
            'roles.*'   => ['string', 'exists:roles,name'],
        ];
    }
}