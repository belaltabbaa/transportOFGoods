<?php

namespace App\Http\Requests\Api\V1\Loads;

use App\Http\Requests\Api\V1\BaseApiRequest;

class UpdateLoadRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'goods_id'             => ['sometimes', 'integer', 'exists:goods_types,id'],
            'pattern'              => ['sometimes', 'nullable', 'string', 'max:255'],
            'load_place'           => ['sometimes', 'nullable', 'string', 'max:255'],
            'unload_place'         => ['sometimes', 'nullable', 'string', 'max:255'],
            'sender'               => ['sometimes', 'integer', 'exists:dests,id'],
            'receiver'             => ['sometimes', 'integer', 'exists:dests,id'],
            'required_truck_count' => ['sometimes', 'integer', 'min:1'],
            'state_id'             => ['sometimes', 'nullable', 'integer', 'exists:load_states,id'],
            'required_truck_type'  => ['sometimes', 'nullable', 'integer', 'exists:truck_types,id'],
        ];
    }
}
