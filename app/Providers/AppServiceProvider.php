<?php

namespace App\Providers;

use App\Core\Database;
use App\Services\AuthService;
use App\Services\CartService;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use PDO;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // One PDO connection for the whole request, created lazily the first time a repository needs it.
        $this->app->singleton(PDO::class, function () {
            return Database::getInstance(config('database.connections.mysql'))->getConnection();
        });

        // Services that remember state during a request.
        $this->app->singleton(AuthService::class);
        $this->app->singleton(CartService::class);
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Make the logged-in user and the cart badge available in the main layout.
        View::composer('layouts.app', function ($view) {
            $view->with('authUser', $this->app->make(AuthService::class)->user());
            $view->with('cartCount', $this->app->make(CartService::class)->count());
        });
    }
}
