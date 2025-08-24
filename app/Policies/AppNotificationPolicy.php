<?php

namespace App\Policies;

use App\Models\AppNotification;
use App\Models\User;

class AppNotificationPolicy
{
    public function before(User $user): ?bool
    {
        // Allow full access to admin
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return false; // non-admin blocked by before()
    }

    public function view(User $user, AppNotification $appNotification): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }
}
