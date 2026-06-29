<?php

namespace App\Modules\Accounts\Http\Requests;

use App\Modules\Accounts\Models\CustomerProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        // Sensitive values + the front ID photo are required the first time, then optional
        // (so a user can edit address/phone later without re-entering everything).
        $profile = $this->user()->customerProfile;

        return [
            'date_of_birth' => ['required', 'date', 'before_or_equal:'.now()->subYears(18)->format('Y-m-d')],
            'phone' => ['nullable', 'string', 'max:20'],
            'id_type' => ['required', Rule::in(CustomerProfile::ID_TYPES)],
            'id_number' => [$profile?->id_number ? 'nullable' : 'required', 'string', 'max:40'],
            'ssn' => [$profile?->ssn ? 'nullable' : 'required', 'regex:/^\d{3}-?\d{2}-?\d{4}$/'],
            'address_line1' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'size:2'],
            'postal_code' => ['required', 'string', 'max:10'],
            'id_front' => [$profile?->id_front_path ? 'nullable' : 'required', 'image', 'max:4096'],
            'id_back' => ['nullable', 'image', 'max:4096'],
            'certified_eligible' => ['accepted'],
            'newsletter_opt_in' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'date_of_birth.before_or_equal' => 'You must be at least 18 years old to create an account.',
            'ssn.regex' => 'Enter a valid SSN, e.g. 123-45-6789.',
            'certified_eligible.accepted' => 'You must certify that you are legally eligible to purchase firearms.',
        ];
    }
}
