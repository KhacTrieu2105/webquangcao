<?php

namespace App\Providers;

use App\Models\AdvertisingBoard;
use App\Models\Order;
use App\Models\User;
use App\Policies\AdvertisingBoardPolicy;
use App\Policies\OrderPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Paginator::useBootstrapFive();

        Gate::policy(AdvertisingBoard::class, AdvertisingBoardPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);

        Gate::define('access-admin', fn (User $user) => $user->isAdmin());
        Gate::define('access-seller', fn (User $user) => $user->isSeller());
        Gate::define('permission', fn (User $user, string $slug) => $user->hasPermission($slug));
    }
}
