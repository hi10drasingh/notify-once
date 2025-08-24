<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\NotificationRead;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationReadSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $notifications = AppNotification::all();

        foreach ($users as $user) {
            // For each user, randomly mark some notifications as read
            $notifications->random(rand(0, $notifications->count()))->each(function ($notification) use ($user) {
                NotificationRead::create([
                    'user_id' => $user->id,
                    'app_notification_id' => $notification->id,
                    'read_at' => now()->subMinutes(rand(1, 1000)),
                ]);
            });
        }
    }
}
