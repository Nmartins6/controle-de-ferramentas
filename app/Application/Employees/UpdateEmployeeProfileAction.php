<?php

namespace App\Application\Employees;

use App\Models\EmployeeProfile;
use App\Models\MaintenanceTeam;
use App\Models\Position;
use Illuminate\Validation\ValidationException;

final class UpdateEmployeeProfileAction
{
    /**
     * @param  array{position_id: int, maintenance_team_id: int, active?: bool, notes?: string|null}  $data
     */
    public function execute(EmployeeProfile $employee, array $data): EmployeeProfile
    {
        $this->ensureActivePosition($data['position_id']);
        $this->ensureActiveMaintenanceTeam($data['maintenance_team_id']);

        $employee->update([
            'position_id' => $data['position_id'],
            'maintenance_team_id' => $data['maintenance_team_id'],
            'active' => $data['active'] ?? $employee->active,
            'notes' => $data['notes'] ?? null,
        ]);

        return $employee;
    }

    private function ensureActivePosition(int $positionId): void
    {
        $positionIsActive = Position::query()
            ->active()
            ->whereKey($positionId)
            ->exists();

        if ($positionIsActive) {
            return;
        }

        throw ValidationException::withMessages([
            'position_id' => 'O cargo vinculado deve estar ativo.',
        ]);
    }

    private function ensureActiveMaintenanceTeam(int $teamId): void
    {
        $teamIsActive = MaintenanceTeam::query()
            ->active()
            ->whereKey($teamId)
            ->exists();

        if ($teamIsActive) {
            return;
        }

        throw ValidationException::withMessages([
            'maintenance_team_id' => 'A equipe vinculada deve estar ativa.',
        ]);
    }
}
