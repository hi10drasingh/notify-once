<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNotificationRequest;
use App\Models\AppNotification;
use App\Models\User;

class NotificationsController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', AppNotification::class);
        $notifications = AppNotification::query()
            ->latest('id')
            ->paginate(15);

        return view('admin.notifications.index', compact('notifications'));
    }

    public function create()
    {
        $this->authorize('create', AppNotification::class);
        $users = User::orderBy('name')->select('id', 'name', 'email')->limit(200)->get(); // simple picker

        return view('admin.notifications.create', compact('users'));
    }

    public function store(StoreNotificationRequest $request)
    {
        $this->authorize('create', AppNotification::class);
        $notification = AppNotification::create([
            ...$request->validated(),
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.notifications.show', $notification)
            ->with('status', 'Notification created.');
    }

    public function show(AppNotification $notification)
    {
        $this->authorize('view', $notification);

        return view('admin.notifications.show', compact('notification'));
    }
}
