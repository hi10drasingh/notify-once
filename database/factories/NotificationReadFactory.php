<?php

namespace Database\Factories;

use App\Models\AppNotification;
use App\Models\NotificationRead;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationReadFactory extends Factory
{
    protected $model = NotificationRead::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'app_notification_id' => AppNotification::factory(),
            'read_at' => now(),
        ];
    }
}
