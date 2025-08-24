<?php

namespace Database\Factories;

use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppNotificationFactory extends Factory
{
    protected $model = AppNotification::class;

    public function definition(): array
    {
        return [
            'type' => fake()->randomElement(['marketing', 'invoices', 'system']),
            'short_text' => fake()->sentence(6),
            'destination_type' => fake()->randomElement(['all', 'user']),
            'destination_user_id' => null,
            'expires_at' => now()->addDays(rand(1, 10)),
            'created_by' => User::factory(),
        ];
    }
}
