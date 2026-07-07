<?php

namespace App\Application\Employees;

use App\Enums\UserRole;
use App\Models\EmployeeProfile;
use App\Models\MaintenanceTeam;
use App\Models\Position;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class CreateEmployeeProfileAction
{
    /**
     * @param  array{
     *     user_id?: int|null,
     *     name?: string|null,
     *     email?: string|null,
     *     password?: string|null,
     *     position_id: int,
     *     maintenance_team_id: int,
     *     tool_code: string,
     *     notes?: string|null
     * }  $data
     */
    public function execute(array $data): EmployeeProfile
    {
        return DB::transaction(function () use ($data): EmployeeProfile {
            $user = isset($data['user_id']) && $data['user_id']
                ? User::query()->findOrFail($data['user_id'])
                : User::query()->create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                    'role' => UserRole::Maintainer,
                ]);

            $this->ensureMaintainer($user);
            $this->ensureActivePosition($data['position_id']);
            $this->ensureActiveMaintenanceTeam($data['maintenance_team_id']);

            return EmployeeProfile::query()->create([
                'user_id' => $user->id,
                'position_id' => $data['position_id'],
                'maintenance_team_id' => $data['maintenance_team_id'],
                'tool_code' => $data['tool_code'],
                'active' => true,
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    private function ensureMaintainer(User $user): void
    {
        if ($user->hasRole(UserRole::Maintainer)) {
            return;
        }

        throw ValidationException::withMessages([
            'user_id' => 'O usuario vinculado deve ter perfil de manutentor.',
        ]);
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
