<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Position;
use App\Models\User;

class PositionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission(Permission::ViewPositions)
            || $user->hasPermission(Permission::ManagePositions);
    }

    public function view(User $user, Position $position): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasPermission(Permission::ManagePositions);
    }

    public function update(User $user, Position $position): bool
    {
        return $user->hasPermission(Permission::ManagePositions);
    }

    public function deactivate(User $user, Position $position): bool
    {
        return $user->hasPermission(Permission::ManagePositions);
    }

    public function delete(User $user, Position $position): bool
    {
        return false;
    }

    public function restore(User $user, Position $position): bool
    {
        return false;
    }

    public function forceDelete(User $user, Position $position): bool
    {
        return false;
    }
}
