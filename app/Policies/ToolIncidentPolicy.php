<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Enums\ToolIncidentStatus;
use App\Enums\UserRole;
use App\Models\ToolIncident;
use App\Models\User;

class ToolIncidentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission(Permission::ViewIncidents)
            || $user->hasPermission(Permission::ManageIncidents)
            || $user->hasPermission(Permission::ReportToolIncident);
    }

    public function view(User $user, ToolIncident $incident): bool
    {
        if ($user->isAdmin() || $user->isPcm()) {
            return $user->hasPermission(Permission::ViewIncidents)
                || $user->hasPermission(Permission::ManageIncidents);
        }

        if ($user->isManager()) {
            return (
                $user->hasPermission(Permission::ViewIncidents)
                || $user->hasPermission(Permission::ManageIncidents)
            ) && $incident->employeeProfile->belongsToManager($user);
        }

        return $user->hasPermission(Permission::ReportToolIncident)
            && $incident->employeeProfile->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission(Permission::ManageIncidents)
            || $user->hasPermission(Permission::ReportToolIncident);
    }

    public function markInReview(User $user, ToolIncident $incident): bool
    {
        return $this->canManageIncident($user, $incident)
            && $incident->status === ToolIncidentStatus::Open->value;
    }

    public function resolve(User $user, ToolIncident $incident): bool
    {
        return $this->canManageIncident($user, $incident)
            && in_array($incident->status, [
                ToolIncidentStatus::Open->value,
                ToolIncidentStatus::InReview->value,
            ], true);
    }

    public function cancel(User $user, ToolIncident $incident): bool
    {
        return $user->hasRole(UserRole::Maintainer)
            && $user->hasPermission(Permission::ReportToolIncident)
            && $incident->status === ToolIncidentStatus::Open->value
            && $incident->employeeProfile->user_id === $user->id;
    }

    public function update(User $user, ToolIncident $incident): bool
    {
        return false;
    }

    public function delete(User $user, ToolIncident $incident): bool
    {
        return false;
    }

    public function restore(User $user, ToolIncident $incident): bool
    {
        return false;
    }

    public function forceDelete(User $user, ToolIncident $incident): bool
    {
        return false;
    }

    private function canManageIncident(User $user, ToolIncident $incident): bool
    {
        if (! $user->hasPermission(Permission::ManageIncidents)) {
            return false;
        }

        return $user->isAdmin()
            || ($user->isManager() && $incident->employeeProfile->belongsToManager($user));
    }
}
