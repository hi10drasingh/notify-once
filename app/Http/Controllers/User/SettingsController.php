<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSettingsRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('user.settings.edit', ['user' => auth()->user()]);
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->update($request->only([
            'notifications_enabled',
            'email',
            'phone',
            'phone_e164',
        ]));

        return back()->with('status', 'Settings updated.');
    }
}
