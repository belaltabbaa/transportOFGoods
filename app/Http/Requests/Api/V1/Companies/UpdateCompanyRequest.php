<?php

namespace App\Http\Requests\Api\V1\Companies;

use App\Http\Requests\Api\V1\BaseApiRequest;
use App\Support\CenterContext;
use Illuminate\Validation\Rule;

class UpdateCompanyRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $ctxCenterId = CenterContext::id();

        return [
            'center_id' => [
                Rule::prohibitedIf($ctxCenterId !== null),
                'integer',
                'exists:centers,id',
            ],

            'name' => ['sometimes', 'string', 'max:255'],
            'manager_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:255'],
            'manager' => ['sometimes', 'nullable', 'string'],
            'country' => ['sometimes', 'nullable', 'string', 'max:255'],

            'created_date' => ['sometimes', 'nullable', 'date'],
            'is_government' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
