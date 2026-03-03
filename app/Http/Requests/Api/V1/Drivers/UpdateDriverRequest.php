<?php

namespace App\Http\Requests\Api\V1\Drivers;

use App\Http\Requests\Api\V1\BaseApiRequest;
use App\Support\CenterContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class UpdateDriverRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        if (!$user) {
            return false;
        }

        if (method_exists($user, 'hasRole') && $user->hasRole('super_admin')) {
            return true;
        }

        return method_exists($user, 'can') ? $user->can('drivers.update') : true;
    }

    protected function prepareForValidation(): void
    {
        $proofNum = $this->input('proof_num');
        if (($proofNum === null || $proofNum === '') && $this->filled('code')) {
            $proofNum = $this->input('code');
        }
        if (($proofNum === null || $proofNum === '') && $this->filled('national_id')) {
            $proofNum = $this->input('national_id');
        }

        $firstName = $this->input('first_name');
        $lastName = $this->input('last_name');
        if (($firstName === null || $firstName === '' || $lastName === null || $lastName === '') && $this->filled('name')) {
            $parts = preg_split('/\s+/', trim((string) $this->input('name'))) ?: [];
            if (($firstName === null || $firstName === '') && isset($parts[0])) {
                $firstName = $parts[0];
            }
            if (($lastName === null || $lastName === '') && count($parts) > 1) {
                $lastName = implode(' ', array_slice($parts, 1));
            }
        }

        $this->merge(array_filter([
            'proof_num' => $proofNum,
            'first_name' => $firstName,
            'last_name' => $lastName,
        ], fn ($value) => $value !== null));
    }

    public function rules(): array
    {
        $ctxCenterId = CenterContext::id();

        $driverParam = $this->route('driver');
        $driverId = $driverParam instanceof Model ? (int) $driverParam->getKey() : (int) $driverParam;
        $currentProofType = $driverParam instanceof Model ? (string) $driverParam->proof_type : '';
        $proofType = (string) ($this->input('proof_type') ?: $currentProofType);

        return [
            'center_id' => [
                Rule::prohibitedIf($ctxCenterId !== null),
                'integer',
                'exists:centers,id',
            ],

            'proof_type' => ['sometimes', 'string', 'max:50'],
            'proof_num' => [
                'sometimes',
                'string',
                'max:100',
                Rule::unique('drivers', 'proof_num')
                    ->ignore($driverId)
                    ->where(fn ($query) => $query->where('proof_type', $proofType)),
            ],

            'first_name' => ['sometimes', 'string', 'max:150'],
            'last_name' => ['sometimes', 'string', 'max:150'],
            'father_name' => ['sometimes', 'nullable', 'string', 'max:150'],
            'mother_name' => ['sometimes', 'nullable', 'string', 'max:150'],

            'birth_date' => ['sometimes', 'nullable', 'date'],
            'birth_place' => ['sometimes', 'nullable', 'string', 'max:255'],
            'gender' => ['sometimes', 'nullable', 'string', 'max:20'],
            'nationality' => ['sometimes', 'nullable', 'string', 'max:100'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:30'],

            'address_governorate' => ['sometimes', 'nullable', 'string', 'max:255'],
            'address_city' => ['sometimes', 'nullable', 'string', 'max:255'],
            'address_district' => ['sometimes', 'nullable', 'string', 'max:255'],

            'identity_expiry' => ['sometimes', 'nullable', 'date'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
