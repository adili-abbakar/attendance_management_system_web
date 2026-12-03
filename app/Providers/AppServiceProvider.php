<?php

namespace App\Providers;

use App\Enums\AccountStatus;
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

        $activeSuperUser = fn($user) => $user->is_super_user && $user->status === AccountStatus::ACTIVE;


        Gate::define('access-super-user', $activeSuperUser);
        Gate::define('manage-super-users', $activeSuperUser);
        Gate::define('manage-platform-settings', $activeSuperUser);
        Gate::define('view-platform-activity-logs', $activeSuperUser);
    }
}
