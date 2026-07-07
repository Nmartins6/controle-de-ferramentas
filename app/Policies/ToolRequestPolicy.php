<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Enums\ToolRequestStatus;
use App\Models\ToolRequest;
use App\Models\User;

class ToolRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission(Permission::ViewRequests)
            || $user->hasPermission(Permission::ManageRequests)
            || $user->hasPermission(Permission::RequestTools);
    }

    public function view(User $user, ToolRequest $request): bool
    {
        if ($user->isAdmin() || $user->isPcm()) {
            return $user->hasPermission(Permission::ViewRequests)
                || $user->hasPermission(Permission::ManageRequests);
        }

        if ($user->isManager()) {
            return (
                $user->hasPermission(Permission::ViewRequests)
                || $user->hasPermission(Permission::ManageRequests)
            ) && $request->employeeProfile->belongsToManager($user);
        }

        return $user->hasPermission(Permission::RequestTools)
            && $request->employeeProfile->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission(Permission::ManageRequests)
            || $user->hasPermission(Permission::RequestTools);
    }

    public function approve(User $user, ToolRequest $request): bool
    {
        return $this->canManageRequest($user, $request)
            && $request->status === ToolRequestStatus::Pending->value;
    }

    public function reject(User $user, ToolRequest $request): bool
    {
        return $this->canManageRequest($user, $request)
            && $request->status === ToolRequestStatus::Pending->value;
    }

    public function cancel(User $user, ToolRequest $request): bool
    {
        return $user->hasPermission(Permission::RequestTools)
            && $request->status === ToolRequestStatus::Pending->value
            && $request->employeeProfile->user_id === $user->id;
    }

    public function update(User $user, ToolRequest $request): bool
    {
        return false;
    }

    public function delete(User $user, ToolRequest $request): bool
    {
        return false;
    }

    public function restore(User $user, ToolRequest $request): bool
    {
        return false;
    }

    public function forceDelete(User $user, ToolRequest $request): bool
    {
        return false;
    }

    private function canManageRequest(User $user, ToolRequest $request): bool
    {
        if (! $user->hasPermission(Permission::ManageRequests)) {
            return false;
        }

        return $user->isAdmin()
            || ($user->isManager() && $request->employeeProfile->belongsToManager($user));
    }
}
