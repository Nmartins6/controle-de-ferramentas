<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\EmployeeProfile;
use App\Models\User;

class EmployeeProfilePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission(Permission::ViewMaintainers)
            || $user->hasPermission(Permission::ManageMaintainers);
    }

    public function view(User $user, EmployeeProfile $employee): bool
    {
        return $this->viewAny($user) || $employee->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission(Permission::ManageMaintainers);
    }

    public function update(User $user, EmployeeProfile $employee): bool
    {
        return $user->hasPermission(Permission::ManageMaintainers);
    }

    public function deactivate(User $user, EmployeeProfile $employee): bool
    {
        return $user->hasPermission(Permission::ManageMaintainers);
    }

    public function delete(User $user, EmployeeProfile $employee): bool
    {
        return false;
    }

    public function restore(User $user, EmployeeProfile $employee): bool
    {
        return false;
    }

    public function forceDelete(User $user, EmployeeProfile $employee): bool
    {
        return false;
    }
}
