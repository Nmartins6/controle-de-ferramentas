<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\ToolType;
use App\Models\User;

class ToolTypePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission(Permission::ViewTools)
            || $user->hasPermission(Permission::ManageTools);
    }

    public function view(User $user, ToolType $toolType): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasPermission(Permission::ManageTools);
    }

    public function update(User $user, ToolType $toolType): bool
    {
        return $user->hasPermission(Permission::ManageTools);
    }

    public function deactivate(User $user, ToolType $toolType): bool
    {
        return $user->hasPermission(Permission::ManageTools);
    }

    public function delete(User $user, ToolType $toolType): bool
    {
        return false;
    }

    public function restore(User $user, ToolType $toolType): bool
    {
        return false;
    }

    public function forceDelete(User $user, ToolType $toolType): bool
    {
        return false;
    }
}
