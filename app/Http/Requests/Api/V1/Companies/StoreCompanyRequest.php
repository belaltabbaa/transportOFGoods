<?php

namespace App\Http\Requests\Api\V1\Companies;

use App\Http\Requests\Api\V1\BaseApiRequest;
use App\Support\CenterContext;

class StoreCompanyRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $ctxCenterId = CenterContext::id();

        return [
            'center_id' => $ctxCenterId === null
                ? ['required', 'integer', 'exists:centers,id']
                : ['prohibited'],

            'name' => ['required', 'string', 'max:255'],
            'manager_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'manager' => ['nullable', 'string'],
            'country' => ['nullable', 'string', 'max:255'],

            'created_date' => ['nullable', 'date'],
            'is_government' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
