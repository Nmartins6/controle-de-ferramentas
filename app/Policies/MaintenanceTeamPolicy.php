<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\MaintenanceTeam;
use App\Models\User;

class MaintenanceTeamPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission(Permission::ViewMaintenanceTeams)
            || $user->hasPermission(Permission::ManageMaintenanceTeams);
    }

    public function view(User $user, MaintenanceTeam $team): bool
    {
        if ($user->isAdmin() || $user->isPcm()) {
            return $this->viewAny($user);
        }

        return $user->isManager()
            && $user->hasPermission(Permission::ViewMaintenanceTeams)
            && $team->manager_user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission(Permission::ManageMaintenanceTeams);
    }

    public function update(User $user, MaintenanceTeam $team): bool
    {
        return $user->hasPermission(Permission::ManageMaintenanceTeams);
    }

    public function deactivate(User $user, MaintenanceTeam $team): bool
    {
        return $user->hasPermission(Permission::ManageMaintenanceTeams)
            && $team->active;
    }

    public function delete(User $user, MaintenanceTeam $team): bool
    {
        return false;
    }

    public function restore(User $user, MaintenanceTeam $team): bool
    {
        return false;
    }

    public function forceDelete(User $user, MaintenanceTeam $team): bool
    {
        return false;
    }
}
