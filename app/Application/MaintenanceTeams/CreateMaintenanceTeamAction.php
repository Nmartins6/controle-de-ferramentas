<?php

namespace App\Application\MaintenanceTeams;

use App\Enums\UserRole;
use App\Models\MaintenanceTeam;
use App\Models\User;
use Illuminate\Validation\ValidationException;

final class CreateMaintenanceTeamAction
{
    /**
     * @param  array{name: string, manager_user_id: int, notes?: string|null}  $data
     */
    public function execute(array $data): MaintenanceTeam
    {
        $this->ensureManagerUser($data['manager_user_id']);

        return MaintenanceTeam::query()->create([
            'name' => $data['name'],
            'manager_user_id' => $data['manager_user_id'],
            'active' => true,
            'notes' => $data['notes'] ?? null,
        ]);
    }

    private function ensureManagerUser(int $managerUserId): void
    {
        $managerExists = User::query()
            ->active()
            ->whereKey($managerUserId)
            ->where('role', UserRole::Manager->value)
            ->exists();

        if ($managerExists) {
            return;
        }

        throw ValidationException::withMessages([
            'manager_user_id' => 'A equipe deve ter um gestor com perfil manager.',
        ]);
    }
}
