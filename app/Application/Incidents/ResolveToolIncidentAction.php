<?php

namespace App\Application\Incidents;

use App\Enums\ToolIncidentStatus;
use App\Models\ToolIncident;
use App\Models\User;
use Illuminate\Validation\ValidationException;

final class ResolveToolIncidentAction
{
    /**
     * @param  array{resolution_notes: string}  $data
     */
    public function execute(ToolIncident $incident, User $resolvedBy, array $data): ToolIncident
    {
        $this->ensureCanResolve($incident);

        $incident->update([
            'status' => ToolIncidentStatus::Resolved->value,
            'resolution_notes' => $data['resolution_notes'],
            'resolved_by_user_id' => $resolvedBy->id,
            'resolved_at' => now(),
        ]);

        return $incident->refresh();
    }

    private function ensureCanResolve(ToolIncident $incident): void
    {
        if (in_array($incident->status, [
            ToolIncidentStatus::Open->value,
            ToolIncidentStatus::InReview->value,
        ], true)) {
            return;
        }

        throw ValidationException::withMessages([
            'status' => 'Apenas ocorrencias abertas ou em analise podem ser resolvidas.',
        ]);
    }
}
