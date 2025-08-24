<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('admin');
        $q = $request->string('q')->toString();

        $users = User::query()
            ->when($q, function (Builder $builder) use ($q) {
                $builder->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->select(['id', 'name', 'email', 'notifications_enabled'])
            ->selectSub(function ($sub) {
                $sub->from('app_notifications as an')
                    ->selectRaw('COUNT(*)')
                    ->where(function ($w) {
                        $w->whereNull('an.expires_at')
                            ->orWhere('an.expires_at', '>', now());
                    })
                    ->where(function ($w) {
                        $w->where('an.destination_type', 'all')
                            ->orWhere(function ($w2) {
                                $w2->where('an.destination_type', 'user')
                                    ->whereColumn('an.destination_user_id', 'users.id');
                            });
                    })
                    ->whereNotExists(function ($nx) {
                        $nx->from('notification_reads as nr')
                            ->whereColumn('nr.app_notification_id', 'an.id')
                            ->whereColumn('nr.user_id', 'users.id');
                    });
            }, 'unread_count')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q'));
    }
}
