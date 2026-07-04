<?php

namespace App\Application\ToolLists;

use App\Enums\EmployeeToolListStatus;
use App\Models\EmployeeProfile;
use App\Models\EmployeeToolList;
use Illuminate\Validation\ValidationException;

final class CreateEmployeeToolListAction
{
    /**
     * @param  array{employee_profile_id: int, notes?: string|null}  $data
     */
    public function execute(array $data): EmployeeToolList
    {
        $employee = EmployeeProfile::query()->findOrFail($data['employee_profile_id']);

        $this->ensureActiveEmployee($employee);
        $this->ensureNoActiveList($employee);

        return EmployeeToolList::query()->create([
            'employee_profile_id' => $employee->id,
            'status' => EmployeeToolListStatus::PendingInitialSetup->value,
            'active' => true,
            'last_reviewed_at' => null,
            'review_due_at' => null,
            'notes' => $data['notes'] ?? null,
        ]);
    }

    private function ensureActiveEmployee(EmployeeProfile $employee): void
    {
        if ($employee->active) {
            return;
        }

        throw ValidationException::withMessages([
            'employee_profile_id' => 'A lista individual deve pertencer a um manutentor ativo.',
        ]);
    }

    private function ensureNoActiveList(EmployeeProfile $employee): void
    {
        $alreadyHasActiveList = $employee->toolLists()
            ->active()
            ->exists();

        if (! $alreadyHasActiveList) {
            return;
        }

        throw ValidationException::withMessages([
            'employee_profile_id' => 'Este manutentor ja possui uma lista individual ativa.',
        ]);
    }
}
