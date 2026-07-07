<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Enums\ToolDeliveryStatus;
use App\Enums\UserRole;
use App\Models\ToolDelivery;
use App\Models\User;

class ToolDeliveryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission(Permission::ViewDeliveries)
            || $user->hasPermission(Permission::ManageDeliveries)
            || $user->hasPermission(Permission::ConfirmToolReceipt);
    }

    public function view(User $user, ToolDelivery $delivery): bool
    {
        if ($user->isAdmin() || $user->isPcm()) {
            return $user->hasPermission(Permission::ViewDeliveries)
                || $user->hasPermission(Permission::ManageDeliveries);
        }

        if ($user->isManager()) {
            return (
                $user->hasPermission(Permission::ViewDeliveries)
                || $user->hasPermission(Permission::ManageDeliveries)
            ) && $delivery->employeeProfile->belongsToManager($user);
        }

        return $user->hasPermission(Permission::ConfirmToolReceipt)
            && $delivery->employeeProfile->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission(Permission::ManageDeliveries);
    }

    public function cancel(User $user, ToolDelivery $delivery): bool
    {
        return $this->canManageDelivery($user, $delivery)
            && $delivery->status === ToolDeliveryStatus::PendingConfirmation->value;
    }

    public function confirm(User $user, ToolDelivery $delivery): bool
    {
        return $user->hasRole(UserRole::Maintainer)
            && $user->hasPermission(Permission::ConfirmToolReceipt)
            && $delivery->status === ToolDeliveryStatus::PendingConfirmation->value
            && $delivery->employeeProfile->user_id === $user->id;
    }

    public function refuse(User $user, ToolDelivery $delivery): bool
    {
        return $user->hasRole(UserRole::Maintainer)
            && $user->hasPermission(Permission::ConfirmToolReceipt)
            && $delivery->status === ToolDeliveryStatus::PendingConfirmation->value
            && $delivery->employeeProfile->user_id === $user->id;
    }

    public function update(User $user, ToolDelivery $delivery): bool
    {
        return false;
    }

    public function delete(User $user, ToolDelivery $delivery): bool
    {
        return false;
    }

    public function restore(User $user, ToolDelivery $delivery): bool
    {
        return false;
    }

    public function forceDelete(User $user, ToolDelivery $delivery): bool
    {
        return false;
    }

    private function canManageDelivery(User $user, ToolDelivery $delivery): bool
    {
        if (! $user->hasPermission(Permission::ManageDeliveries)) {
            return false;
        }

        return $user->isAdmin()
            || ($user->isManager() && $delivery->employeeProfile->belongsToManager($user));
    }
}
