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

        $type = request()->string('type')->toString();                // marketing|invoices|system
        $dest = request()->string('destination')->toString();         // all|user
        $status = request()->string('status')->toString() ?: 'active'; // active|expired|all
        $q = request()->string('q')->toString();                      // search in short_text

        $query = AppNotification::query();

        if ($type) {
            $query->where('type', $type);
        }
        if ($dest) {
            $query->where('destination_type', $dest);
        }
        if ($q) {
            $query->where('short_text', 'like', "%{$q}%");
        }

        if ($status === 'active') {
            $query->where(fn ($w) => $w->whereNull('expires_at')->orWhere('expires_at', '>', now()));
        } elseif ($status === 'expired') {
            $query->whereNotNull('expires_at')->where('expires_at', '<=', now());
        }

        $notifications = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.notifications.index', compact('notifications', 'type', 'dest', 'status', 'q'));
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
