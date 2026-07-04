<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\ToolCategory;
use App\Models\User;

class ToolCategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission(Permission::ViewTools)
            || $user->hasPermission(Permission::ManageTools);
    }

    public function view(User $user, ToolCategory $category): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasPermission(Permission::ManageTools);
    }

    public function update(User $user, ToolCategory $category): bool
    {
        return $user->hasPermission(Permission::ManageTools);
    }

    public function deactivate(User $user, ToolCategory $category): bool
    {
        return $user->hasPermission(Permission::ManageTools);
    }

    public function delete(User $user, ToolCategory $category): bool
    {
        return false;
    }

    public function restore(User $user, ToolCategory $category): bool
    {
        return false;
    }

    public function forceDelete(User $user, ToolCategory $category): bool
    {
        return false;
    }
}
