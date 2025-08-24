<?php

namespace App\Http\Requests;

use App\Services\PhoneValidationService;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'notifications_enabled' => ['required', 'boolean'],
            'email' => ['required', 'email', 'unique:users,email,' . auth()->id()],
            'phone' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'This email is already taken.',
        ];
    }

    protected function passedValidation(): void
    {
        // Only validate/normalize if a phone was provided
        if ($this->filled('phone')) {
            /** @var PhoneValidationService $svc */
            $svc = app(PhoneValidationService::class);
            $result = $svc->validateMobile($this->string('phone')->toString());

            // Merge normalized values back into the request so controller can mass-assign
            $this->merge([
                'phone' => $result['raw'],
                'phone_e164' => $result['e164'],
            ]);
        } else {
            // If phone cleared, also clear normalized value
            $this->merge([
                'phone_e164' => null,
            ]);
        }
    }
}
