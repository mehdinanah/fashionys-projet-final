<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Message;
use App\Models\Wishlist;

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
        // 
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $unreadMessages = Message::where('receiver_id', Auth::id())
                                         ->where('read_status', false)
                                         ->count();
                $view->with('unreadMessages', $unreadMessages);
            }
        });

        //
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $wishlistCount = Wishlist::where('user_id', Auth::id())->count();
                $view->with('wishlistCount', $wishlistCount);
            }
        });
    }
}
