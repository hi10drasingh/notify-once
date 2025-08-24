<?php

namespace App\Providers;

use App\Support\NotificationQueries;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Share unread count on all authenticated views
        View::composer('*', function ($view) {
            $count = 0;
            if (Auth::check()) {
                $count = NotificationQueries::unreadCountForAuth();
            }
            $view->with('globalUnreadCount', $count);
        });
    }
}
