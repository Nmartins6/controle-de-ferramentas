<?php

namespace App\Application\Incidents;

use App\Enums\ToolIncidentStatus;
use App\Models\EmployeeProfile;
use App\Models\EmployeeToolListItem;
use App\Models\ToolIncident;
use App\Models\User;
use Illuminate\Validation\ValidationException;

final class CreateToolIncidentAction
{
    /**
     * @param  array{employee_profile_id: int, reported_by_user_id?: int|null, tool_type_id?: int|null, employee_tool_list_item_id?: int|null, type: string, description: string}  $data
     */
    public function execute(User $reportedBy, array $data): ToolIncident
    {
        $employee = EmployeeProfile::query()->findOrFail($data['employee_profile_id']);
        $listItem = $this->findListItem($data['employee_tool_list_item_id'] ?? null);

        $this->ensureEmployeeVisibleToReporter($employee, $reportedBy);
        $this->ensureActiveEmployee($employee);
        $this->ensureListItemBelongsToEmployee($employee, $listItem);
        $this->ensureToolTypeMatchesListItem($data['tool_type_id'] ?? null, $listItem);

        return ToolIncident::query()->create([
            'employee_profile_id' => $employee->id,
            'reported_by_user_id' => $reportedBy->id,
            'tool_type_id' => $data['tool_type_id'] ?? null,
            'employee_tool_list_item_id' => $listItem?->id,
            'type' => $data['type'],
            'status' => ToolIncidentStatus::Open->value,
            'description' => $data['description'],
            'resolution_notes' => null,
            'resolved_by_user_id' => null,
            'resolved_at' => null,
            'cancelled_at' => null,
        ]);
    }

    private function findListItem(?int $listItemId): ?EmployeeToolListItem
    {
        if ($listItemId === null) {
            return null;
        }

        return EmployeeToolListItem::query()
            ->with('employeeToolList')
            ->findOrFail($listItemId);
    }

    private function ensureEmployeeVisibleToReporter(EmployeeProfile $employee, User $reportedBy): void
    {
        if ($employee->isVisibleTo($reportedBy)) {
            return;
        }

        throw ValidationException::withMessages([
            'employee_profile_id' => 'Usuario nao pode criar ocorrencia para este manutentor.',
        ]);
    }

    private function ensureActiveEmployee(EmployeeProfile $employee): void
    {
        if ($employee->active) {
            return;
        }

        throw ValidationException::withMessages([
            'employee_profile_id' => 'A ocorrencia deve pertencer a um manutentor ativo.',
        ]);
    }

    private function ensureListItemBelongsToEmployee(EmployeeProfile $employee, ?EmployeeToolListItem $listItem): void
    {
        if ($listItem === null || $listItem->employeeToolList->employee_profile_id === $employee->id) {
            return;
        }

        throw ValidationException::withMessages([
            'employee_tool_list_item_id' => 'O item informado deve pertencer ao mesmo manutentor da ocorrencia.',
        ]);
    }

    private function ensureToolTypeMatchesListItem(?int $toolTypeId, ?EmployeeToolListItem $listItem): void
    {
        if ($toolTypeId === null || $listItem === null || $listItem->tool_type_id === $toolTypeId) {
            return;
        }

        throw ValidationException::withMessages([
            'tool_type_id' => 'O tipo de ferramenta deve ser o mesmo do item da lista individual.',
        ]);
    }
}
