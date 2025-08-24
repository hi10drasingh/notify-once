<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class ImpersonationController extends Controller
{
    public function start(User $user): RedirectResponse
    {
        $this->authorize('admin');

        // Avoid impersonating the admin as themselves
        if (auth()->id() === $user->id) {
            return back()->with('status', 'Already using this account.');
        }

        session()->put('impersonate_id', $user->id);

        // If not already set by middleware, store who initiated
        if (! session()->has('impersonator_id')) {
            session()->put('impersonator_id', auth()->id());
        }

        return redirect()->route('user.notifications.index')->with('status', "Now impersonating {$user->name}.");
    }

    public function stop(): RedirectResponse
    {
        // Only allow stop if we are impersonating
        if (! session()->has('impersonate_id')) {
            return back()->with('status', 'Not impersonating.');
        }

        $impersonatorId = session()->pull('impersonator_id');
        session()->forget('impersonate_id');

        // If the impersonator is still a valid user, log them back in
        if ($impersonatorId) {
            auth()->loginUsingId($impersonatorId);
        }

        return redirect()->route('admin.users.index')->with('status', 'Stopped impersonation.');
    }
}
