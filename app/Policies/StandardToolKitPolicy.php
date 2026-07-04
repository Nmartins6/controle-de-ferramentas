<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\StandardToolKit;
use App\Models\User;

class StandardToolKitPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission(Permission::ViewStandardToolKits)
            || $user->hasPermission(Permission::ManageStandardToolKits);
    }

    public function view(User $user, StandardToolKit $kit): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasPermission(Permission::ManageStandardToolKits);
    }

    public function update(User $user, StandardToolKit $kit): bool
    {
        return $user->hasPermission(Permission::ManageStandardToolKits);
    }

    public function deactivate(User $user, StandardToolKit $kit): bool
    {
        return $user->hasPermission(Permission::ManageStandardToolKits);
    }

    public function delete(User $user, StandardToolKit $kit): bool
    {
        return false;
    }

    public function restore(User $user, StandardToolKit $kit): bool
    {
        return false;
    }

    public function forceDelete(User $user, StandardToolKit $kit): bool
    {
        return false;
    }
}
