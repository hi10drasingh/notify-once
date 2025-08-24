<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Database\Seeder;

class AppNotificationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();

        // Global notifications (visible to all users)
        AppNotification::factory(5)->create([
            'destination_type' => 'all',
            'created_by' => $admin->id,
        ]);

        // User-targeted notifications
        $users = User::inRandomOrder()->take(3)->get();
        foreach ($users as $user) {
            AppNotification::factory()->create([
                'destination_type' => 'user',
                'destination_user_id' => $user->id,
                'created_by' => $admin->id,
            ]);
        }
    }
}
