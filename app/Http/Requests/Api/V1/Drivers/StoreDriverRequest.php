<?php

namespace App\Http\Requests\Api\V1\Drivers;

use App\Http\Requests\Api\V1\BaseApiRequest;
use App\Support\CenterContext;
use Illuminate\Validation\Rule;

class StoreDriverRequest extends BaseApiRequest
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

        return method_exists($user, 'can') ? $user->can('drivers.create') : true;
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
        $proofType = (string) $this->input('proof_type');

        return [
            'center_id' => $ctxCenterId === null
                ? ['required', 'integer', 'exists:centers,id']
                : ['nullable', 'integer', 'exists:centers,id'],

            'proof_type' => ['required', 'string', 'max:50'],
            'proof_num' => [
                'required',
                'string',
                'max:100',
                Rule::unique('drivers', 'proof_num')->where(
                    fn ($query) => $query->where('proof_type', $proofType)
                ),
            ],

            'first_name' => ['required', 'string', 'max:150'],
            'last_name' => ['required', 'string', 'max:150'],
            'father_name' => ['nullable', 'string', 'max:150'],
            'mother_name' => ['nullable', 'string', 'max:150'],

            'birth_date' => ['nullable', 'date'],
            'birth_place' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:20'],
            'nationality' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],

            'address_governorate' => ['nullable', 'string', 'max:255'],
            'address_city' => ['nullable', 'string', 'max:255'],
            'address_district' => ['nullable', 'string', 'max:255'],

            'identity_expiry' => ['nullable', 'date'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
