<?php

namespace App\Http\Requests\Api\V1;

use App\Support\CenterContext;
use Illuminate\Validation\Rule;

class StoreDriverRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        if (!$user) return false;

        if (method_exists($user, 'hasRole') && $user->hasRole('super_admin')) {
            return true;
        }

        return method_exists($user, 'can') ? $user->can('drivers.create') : true;
    }

    public function rules(): array
    {
        $ctxCenterId = CenterContext::id();

        return [
            'center_id' => $ctxCenterId === null
                ? ['required', 'integer', 'exists:centers,id']
                : ['prohibited'],

            'code' => ['required', 'string', 'max:50', Rule::unique('drivers', 'code')],
            'name' => ['required', 'string', 'max:150'],

            'phone' => ['nullable', 'string', 'max:30'],
            'national_id' => ['nullable', 'string', 'max:50'],
            'license_number' => ['nullable', 'string', 'max:80'],

            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
