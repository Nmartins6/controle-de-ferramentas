<?php

namespace App\Application\MaintenanceTeams;

use App\Models\MaintenanceTeam;

final class DeactivateMaintenanceTeamAction
{
    public function execute(MaintenanceTeam $team): MaintenanceTeam
    {
        $team->update(['active' => false]);

        return $team;
    }
}
