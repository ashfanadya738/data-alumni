<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Skip ngrok browser warning page di local/dev
        if (app()->environment('local')) {
            request()->headers->set('ngrok-skip-browser-warning', '1');
        }

        View::composer('*', function ($view) {
            if (Auth::check() && Auth::user()->pengguna) {
                $view->with(
                    'unreadNotifCount',
                    Auth::user()->pengguna->unreadNotifications()->count()
                );
            }
        });
    }
}