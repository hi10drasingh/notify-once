<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Policies\AppNotificationPolicy;
use Illuminate\Support\Facades\Gate;
use App\Models\AppNotification;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        AppNotification::class => AppNotificationPolicy::class,
    ];

    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
        Gate::define('admin', fn ($user) => $user?->isAdmin());
    }
}
