<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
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
        // Page links under tables in Bootstrap style
        Paginator::useBootstrapFive();

        // Admin can do everything
        Gate::before(function (User $user, string $ability) {
            if ($user->hasRole('Admin')) {
                return true;
            }
        });
    }
}
