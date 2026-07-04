<?php

namespace App\Providers;

use App\Enums\Permission;
use App\Models\EmployeeProfile;
use App\Models\Position;
use App\Models\User;
use App\Policies\EmployeeProfilePolicy;
use App\Policies\PositionPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Vite;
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
        $this->registerAccessGates();

        Vite::prefetch(concurrency: 3);
    }

    private function registerAccessGates(): void
    {
        Gate::policy(EmployeeProfile::class, EmployeeProfilePolicy::class);
        Gate::policy(Position::class, PositionPolicy::class);

        foreach (Permission::cases() as $permission) {
            Gate::define($permission->value, fn (User $user): bool => $user->hasPermission($permission));
        }
    }
}
