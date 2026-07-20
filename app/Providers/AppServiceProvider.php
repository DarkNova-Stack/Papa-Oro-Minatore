<?php

namespace App\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Events\Login;
use App\Listeners\MigrateGuestCart;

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
        Schema::defaultStringLength(191);

        View::composer('*', function ($view) {
            $key = auth()->check() ? 'cart_' . auth()->id() : 'cart';
            $cart = session()->get($key, []);
            $totalItems = array_sum(array_column($cart, 'quantity'));
            $view->with('totalItems', $totalItems);
        });

        Event::listen(Login::class, MigrateGuestCart::class);
    }
}
