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
        $notifications = AppNotification::query()
            ->latest('id')
            ->paginate(15);

        return view('admin.notifications.index', compact('notifications'));
    }

    public function create()
    {
        $users = User::orderBy('name')->select('id', 'name', 'email')->limit(200)->get(); // simple picker

        return view('admin.notifications.create', compact('users'));
    }

    public function store(StoreNotificationRequest $request)
    {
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
        return view('admin.notifications.show', compact('notification'));
    }
}
