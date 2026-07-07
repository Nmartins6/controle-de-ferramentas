<?php

namespace App\Application\Dashboard;

use App\Enums\EmployeeToolListStatus;
use App\Enums\Permission;
use App\Enums\ToolDeliveryStatus;
use App\Enums\ToolIncidentStatus;
use App\Enums\ToolRequestStatus;
use App\Models\EmployeeProfile;
use App\Models\EmployeeToolList;
use App\Models\ToolDelivery;
use App\Models\ToolIncident;
use App\Models\ToolRequest;
use App\Models\User;
use Illuminate\Support\Carbon;

final class BuildOperationalDashboardAction
{
    /**
     * @return array<string, mixed>
     */
    public function execute(User $user): array
    {
        if ($user->hasPermission(Permission::ViewReports)) {
            return $this->operationalDashboard($user);
        }

        return $this->maintainerDashboard($user);
    }

    /**
     * @return array<string, mixed>
     */
    private function operationalDashboard(User $user): array
    {
        $today = Carbon::today();

        return [
            'mode' => 'manager',
            'scope' => $user->isManager() ? 'team' : 'all',
            'indicators' => [
                'active_maintainers' => $this->employeeQuery($user)
                    ->count(),
                'maintainers_without_active_tool_list' => $this->employeeQuery($user)
                    ->whereDoesntHave('toolLists', fn ($query) => $query->active())
                    ->count(),
                'tool_lists_pending_initial_setup' => $this->activeListsByStatus($user, EmployeeToolListStatus::PendingInitialSetup),
                'tool_lists_outdated' => $this->activeListsByStatus($user, EmployeeToolListStatus::Outdated),
                'tool_lists_under_review' => $this->activeListsByStatus($user, EmployeeToolListStatus::UnderReview),
                'pending_tool_requests' => $this->requestQuery($user)
                    ->where('status', ToolRequestStatus::Pending->value)
                    ->count(),
                'deliveries_pending_confirmation' => $this->deliveryQuery($user)
                    ->where('status', ToolDeliveryStatus::PendingConfirmation->value)
                    ->count(),
                'refused_deliveries' => $this->deliveryQuery($user)
                    ->where('status', ToolDeliveryStatus::Refused->value)
                    ->count(),
                'open_tool_incidents' => $this->incidentQuery($user)
                    ->where('status', ToolIncidentStatus::Open->value)
                    ->count(),
                'tool_incidents_in_review' => $this->incidentQuery($user)
                    ->where('status', ToolIncidentStatus::InReview->value)
                    ->count(),
                'overdue_tool_lists' => $this->listQuery($user)
                    ->active()
                    ->whereDate('review_due_at', '<', $today)
                    ->count(),
                'tool_lists_due_soon' => $this->listQuery($user)
                    ->active()
                    ->whereDate('review_due_at', '>=', $today)
                    ->whereDate('review_due_at', '<=', $today->copy()->addDays(7))
                    ->count(),
            ],
            'generated_at' => now()->toDateTimeString(),
        ];
    }

    private function activeListsByStatus(User $user, EmployeeToolListStatus $status): int
    {
        return $this->listQuery($user)
            ->active()
            ->where('status', $status->value)
            ->count();
    }

    private function employeeQuery(User $user)
    {
        return EmployeeProfile::query()
            ->active()
            ->visibleTo($user);
    }

    private function listQuery(User $user)
    {
        return EmployeeToolList::query()
            ->whereHas('employeeProfile', fn ($query) => $query->visibleTo($user));
    }

    private function requestQuery(User $user)
    {
        return ToolRequest::query()
            ->whereHas('employeeProfile', fn ($query) => $query->visibleTo($user));
    }

    private function deliveryQuery(User $user)
    {
        return ToolDelivery::query()
            ->whereHas('employeeProfile', fn ($query) => $query->visibleTo($user));
    }

    private function incidentQuery(User $user)
    {
        return ToolIncident::query()
            ->whereHas('employeeProfile', fn ($query) => $query->visibleTo($user));
    }

    /**
     * @return array<string, mixed>
     */
    private function maintainerDashboard(User $user): array
    {
        $employee = $user->employeeProfile()
            ->with(['position', 'activeToolList'])
            ->first();

        if (! $employee instanceof EmployeeProfile) {
            return [
                'mode' => 'maintainer',
                'employee' => null,
                'own' => [
                    'tool_list_id' => null,
                    'tool_list_status' => null,
                    'pending_tool_requests' => 0,
                    'deliveries_pending_confirmation' => 0,
                    'open_tool_incidents' => 0,
                ],
                'generated_at' => now()->toDateTimeString(),
            ];
        }

        return [
            'mode' => 'maintainer',
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->user->name,
                'tool_code' => $employee->tool_code,
                'position' => [
                    'id' => $employee->position->id,
                    'name' => $employee->position->name,
                ],
            ],
            'own' => [
                'tool_list_id' => $employee->activeToolList?->id,
                'tool_list_status' => $employee->activeToolList?->status,
                'pending_tool_requests' => ToolRequest::query()
                    ->where('employee_profile_id', $employee->id)
                    ->where('status', ToolRequestStatus::Pending->value)
                    ->count(),
                'deliveries_pending_confirmation' => ToolDelivery::query()
                    ->where('employee_profile_id', $employee->id)
                    ->where('status', ToolDeliveryStatus::PendingConfirmation->value)
                    ->count(),
                'open_tool_incidents' => ToolIncident::query()
                    ->where('employee_profile_id', $employee->id)
                    ->where('status', ToolIncidentStatus::Open->value)
                    ->count(),
            ],
            'generated_at' => now()->toDateTimeString(),
        ];
    }
}
