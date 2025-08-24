<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class PhoneValidationService
{
    public function validateMobile(string $rawPhone): array
    {
        $baseUrl = rtrim(config('services.abstract.base_url'), '/');
        $key = config('services.abstract.key');

        if (blank($key)) {
            throw ValidationException::withMessages([
                'phone' => 'Phone validation service is not configured.',
            ]);
        }

        $response = Http::withToken($key)
            ->timeout((int) config('services.abstract.timeout', 8))
            ->acceptJson()
            ->get($baseUrl, [
                'api_key' => $key,
                'phone'   => $rawPhone,
            ]);

        if ($response->failed()) {
            throw ValidationException::withMessages([
                'phone' => 'Unable to validate phone number at the moment.',
            ]);
        }

        $data = $response->json();

        if (!($data['valid'] ?? false) || ($data['type'] ?? '') !== 'mobile') {
            throw ValidationException::withMessages([
                'phone' => 'The phone number must be a valid mobile number.',
            ]);
        }

        return [
            'raw'   => $rawPhone,
            'e164'  => $data['format']['international'] ?? null,
            'country' => $data['country']['code'] ?? null,
            'carrier' => $data['carrier'] ?? null,
        ];
    }
}
