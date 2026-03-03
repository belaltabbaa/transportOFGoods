<?php

namespace App\Http\Requests\Api\V1\Loads;

use App\Http\Requests\Api\V1\BaseApiRequest;

class StoreLoadRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'goods_id'             => ['required', 'integer', 'exists:goods_types,id'],
            'pattern'              => ['nullable', 'string', 'max:255'],
            'load_place'           => ['nullable', 'string', 'max:255'],
            'unload_place'         => ['nullable', 'string', 'max:255'],
            'sender'               => ['required', 'integer', 'exists:dests,id'],
            'receiver'             => ['required', 'integer', 'exists:dests,id'],
            'required_truck_count' => ['required', 'integer', 'min:1'],
            'state_id'             => ['nullable', 'integer', 'exists:load_states,id'],
            'required_truck_type'  => ['nullable', 'integer', 'exists:truck_types,id'],
        ];
    }
}
