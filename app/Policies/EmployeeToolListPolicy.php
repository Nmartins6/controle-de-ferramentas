<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\EmployeeToolList;
use App\Models\User;

class EmployeeToolListPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission(Permission::ViewToolLists)
            || $user->hasPermission(Permission::ManageToolLists)
            || $user->hasPermission(Permission::ViewOwnToolList);
    }

    public function view(User $user, EmployeeToolList $list): bool
    {
        if ($user->isAdmin() || $user->isPcm()) {
            return $user->hasPermission(Permission::ViewToolLists)
                || $user->hasPermission(Permission::ManageToolLists);
        }

        if ($user->isManager()) {
            return (
                $user->hasPermission(Permission::ViewToolLists)
                || $user->hasPermission(Permission::ManageToolLists)
            ) && $list->employeeProfile->belongsToManager($user);
        }

        return $user->hasPermission(Permission::ViewOwnToolList)
            && $list->employeeProfile->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission(Permission::ManageToolLists);
    }

    public function update(User $user, EmployeeToolList $list): bool
    {
        if (! $user->hasPermission(Permission::ManageToolLists)) {
            return false;
        }

        return $user->isAdmin()
            || ($user->isManager() && $list->employeeProfile->belongsToManager($user));
    }

    public function generatePdf(User $user, EmployeeToolList $list): bool
    {
        if ($user->hasPermission(Permission::GeneratePdf)) {
            return $this->view($user, $list);
        }

        return $user->hasPermission(Permission::ViewOwnToolList)
            && $list->employeeProfile->user_id === $user->id;
    }

    public function delete(User $user, EmployeeToolList $list): bool
    {
        return false;
    }

    public function restore(User $user, EmployeeToolList $list): bool
    {
        return false;
    }

    public function forceDelete(User $user, EmployeeToolList $list): bool
    {
        return false;
    }
}
