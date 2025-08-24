<?php

namespace App\Providers;

use App\Services\PhoneValidationService;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;

class PhoneValidationServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public function register(): void
    {
        $this->app->singleton(PhoneValidationService::class, function () {
            return new PhoneValidationService();
        });
    }

    public function provides(): array
    {
        return [PhoneValidationService::class];
    }
}
