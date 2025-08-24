<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class NotificationsController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // If notifications disabled, just show empty state.
        if (! $user->notifications_enabled) {
            return view('user.notifications.index', [
                'tab' => 'unread',
                'notifications' => collect(), // empty paginator replacement
                'disabled' => true,
            ]);
        }

        $tab = $request->string('tab')->toString() ?: 'unread'; // unread|all

        $base = AppNotification::query()
            ->active()
            ->forUser($user);

        // Add read flag via correlated subquery (exists in notification_reads)
        $base->select('*')->selectSub(function ($q) use ($user) {
            $q->from('notification_reads as nr')
                ->selectRaw('COUNT(*)')
                ->whereColumn('nr.app_notification_id', 'app_notifications.id')
                ->where('nr.user_id', $user->id);
        }, 'read_count');

        if ($tab === 'unread') {
            $base->whereNotExists(function ($nx) use ($user) {
                $nx->from('notification_reads as nr')
                    ->whereColumn('nr.app_notification_id', 'app_notifications.id')
                    ->where('nr.user_id', $user->id);
            });
        }

        $notifications = $base->latest('id')->paginate(10)->withQueryString();

        return view('user.notifications.index', [
            'tab' => $tab,
            'notifications' => $notifications,
            'disabled' => false,
        ]);
    }

    public function markRead(Request $request, int $notificationId)
    {
        $user = $request->user();

        $notification = \App\Models\AppNotification::query()
            ->active()
            ->forUser($user)
            ->findOrFail($notificationId);

        // Insert if not exists
        \App\Models\NotificationRead::firstOrCreate(
            ['user_id' => $user->id, 'app_notification_id' => $notification->id],
            ['read_at' => now()]
        );

        return back()->with('status', 'Notification marked as read.');
    }
}
