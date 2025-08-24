<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Gate via controller/policy; here we just require auth
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['marketing', 'invoices', 'system'])],
            'short_text' => ['required', 'string', 'max:255'],

            'destination_type' => ['required', Rule::in(['all', 'user'])],
            'destination_user_id' => [
                'nullable',
                'integer',
                Rule::requiredIf(fn () => $this->input('destination_type') === 'user'),
                'exists:users,id',
            ],

            'expires_at' => ['nullable', 'date', 'after:now'],
        ];
    }

    public function prepareForValidation(): void
    {
        // Normalize destination_user_id to null if not provided / destination_type != user
        if ($this->input('destination_type') !== 'user') {
            $this->merge(['destination_user_id' => null]);
        }
    }
}
