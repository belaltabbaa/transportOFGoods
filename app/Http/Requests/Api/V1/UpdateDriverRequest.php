<?php

namespace App\Http\Requests\Api\V1;

use App\Support\CenterContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class UpdateDriverRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        if (!$user) return false;

        if (method_exists($user, 'hasRole') && $user->hasRole('super_admin')) {
            return true;
        }

        return method_exists($user, 'can') ? $user->can('drivers.update') : true;
    }

    public function rules(): array
    {
        $ctxCenterId = CenterContext::id();

        $driverParam = $this->route('driver');
        $driverId = $driverParam instanceof Model ? (int) $driverParam->getKey() : (int) $driverParam;

        return [
            'center_id' => [
                Rule::prohibitedIf($ctxCenterId !== null),
                'integer',
                'exists:centers,id',
            ],

            'code' => ['sometimes', 'string', 'max:50', Rule::unique('drivers', 'code')->ignore($driverId)],
            'name' => ['sometimes', 'string', 'max:150'],

            'phone' => ['sometimes', 'nullable', 'string', 'max:30'],
            'national_id' => ['sometimes', 'nullable', 'string', 'max:50'],
            'license_number' => ['sometimes', 'nullable', 'string', 'max:80'],

            'notes' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ];
    }
}
