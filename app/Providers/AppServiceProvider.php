<?php

namespace App\Providers;

use App\Enums\Permission;
use App\Models\EmployeeProfile;
use App\Models\EmployeeToolList;
use App\Models\MaintenanceTeam;
use App\Models\Position;
use App\Models\StandardToolKit;
use App\Models\ToolCategory;
use App\Models\ToolDelivery;
use App\Models\ToolIncident;
use App\Models\ToolRequest;
use App\Models\ToolType;
use App\Models\User;
use App\Policies\EmployeeProfilePolicy;
use App\Policies\EmployeeToolListPolicy;
use App\Policies\MaintenanceTeamPolicy;
use App\Policies\PositionPolicy;
use App\Policies\StandardToolKitPolicy;
use App\Policies\ToolCategoryPolicy;
use App\Policies\ToolDeliveryPolicy;
use App\Policies\ToolIncidentPolicy;
use App\Policies\ToolRequestPolicy;
use App\Policies\ToolTypePolicy;
use App\Policies\UserPolicy;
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
        Gate::policy(EmployeeToolList::class, EmployeeToolListPolicy::class);
        Gate::policy(MaintenanceTeam::class, MaintenanceTeamPolicy::class);
        Gate::policy(Position::class, PositionPolicy::class);
        Gate::policy(StandardToolKit::class, StandardToolKitPolicy::class);
        Gate::policy(ToolCategory::class, ToolCategoryPolicy::class);
        Gate::policy(ToolDelivery::class, ToolDeliveryPolicy::class);
        Gate::policy(ToolIncident::class, ToolIncidentPolicy::class);
        Gate::policy(ToolRequest::class, ToolRequestPolicy::class);
        Gate::policy(ToolType::class, ToolTypePolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        foreach (Permission::cases() as $permission) {
            Gate::define($permission->value, fn (User $user): bool => $user->hasPermission($permission));
        }
    }
}
