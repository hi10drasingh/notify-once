<?php

namespace App\Support;

use App\Models\AppNotification;
use Illuminate\Support\Facades\Auth;

class NotificationQueries
{
    /**
     * Compute unread count for the current user respecting:
     * - notifications_enabled
     * - active (not expired)
     * - destination (all or this user)
     * - excluding reads
     */
    public static function unreadCountForAuth(): int
    {
        $user = Auth::user();
        if (! $user || ! $user->notifications_enabled) {
            return 0;
        }

        return static::unreadForUser($user->id);
    }

    /** Unread count for any user id */
    public static function unreadForUser(int $userId): int
    {
        $user = Auth::user() && Auth::id() === $userId ? Auth::user() : \App\Models\User::find($userId);
        if (! $user || ! $user->notifications_enabled) {
            return 0;
        }

        return AppNotification::query()
            ->active()
            ->forUser($user)
            ->whereNotExists(fn ($nx) => $nx->from('notification_reads as nr')
                ->whereColumn('nr.app_notification_id', 'app_notifications.id')
                ->where('nr.user_id', $user->id)
            )
            ->count();
    }
}
