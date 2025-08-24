<?php

use App\Http\Controllers\Admin\ImpersonationController;
use App\Http\Controllers\Admin\NotificationsController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\NotificationsController as UserNotificationsController;
use App\Http\Controllers\User\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home'))->middleware(['auth'])->name('home');

Route::middleware(['auth'])->name('user.')->group(function () {
    Route::get('/me/notifications', [UserNotificationsController::class, 'index'])->name('notifications.index');
    Route::post('/me/notifications/{notification}/read', [UserNotificationsController::class, 'markRead'])->name('notifications.mark-read');

    Route::get('/me/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/me/settings', [SettingsController::class, 'update'])->name('settings.update');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UsersController::class, 'index'])->name('users.index');

    // Notifications
    Route::get('/notifications', [NotificationsController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/create', [NotificationsController::class, 'create'])->name('notifications.create');
    Route::post('/notifications', [NotificationsController::class, 'store'])->name('notifications.store');
    Route::get('/notifications/{notification}', [NotificationsController::class, 'show'])->name('notifications.show');

    Route::post('/impersonate/{user}', [ImpersonationController::class, 'start'])->name('impersonate.start')->where('user', '[0-9]+');
});

// Stop impersonation (allowed for any authenticated user that is impersonating)
Route::middleware(['auth'])->post('/admin/impersonate/stop', [ImpersonationController::class, 'stop'])->name('admin.impersonate.stop');

require __DIR__.'/auth.php';
