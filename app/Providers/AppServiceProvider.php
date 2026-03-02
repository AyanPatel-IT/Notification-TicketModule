<?php

namespace App\Providers;

use App\Models\NotificationModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::unguard();
        View::composer('components.layout', function ($view) {
            $unreadNotiCount = 0;

            if (auth()->check()) {
                $unreadNotiCount = NotificationModel::where('user_id', Auth::id())->where('is_read', false)->count();
            }
            $view->with('unreadNotiCount', $unreadNotiCount);
        });
    }
}
