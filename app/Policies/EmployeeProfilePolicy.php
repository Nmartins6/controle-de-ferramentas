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
        if ($user->isAdmin() || $user->isPcm()) {
            return $this->viewAny($user);
        }

        if ($user->isManager()) {
            return $this->viewAny($user) && $employee->belongsToManager($user);
        }

        return $user->isMaintainer() && $employee->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission(Permission::ManageMaintainers);
    }

    public function update(User $user, EmployeeProfile $employee): bool
    {
        if (! $user->hasPermission(Permission::ManageMaintainers)) {
            return false;
        }

        return $user->isAdmin()
            || ($user->isManager() && $employee->belongsToManager($user));
    }

    public function deactivate(User $user, EmployeeProfile $employee): bool
    {
        return $this->update($user, $employee);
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
