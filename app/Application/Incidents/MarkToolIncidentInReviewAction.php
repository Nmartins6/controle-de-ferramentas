<?php

namespace App\Application\Incidents;

use App\Enums\ToolIncidentStatus;
use App\Models\ToolIncident;
use Illuminate\Validation\ValidationException;

final class MarkToolIncidentInReviewAction
{
    public function execute(ToolIncident $incident): ToolIncident
    {
        $this->ensureOpen($incident);

        $incident->update([
            'status' => ToolIncidentStatus::InReview->value,
        ]);

        return $incident->refresh();
    }

    private function ensureOpen(ToolIncident $incident): void
    {
        if ($incident->status === ToolIncidentStatus::Open->value) {
            return;
        }

        throw ValidationException::withMessages([
            'status' => 'Apenas ocorrencias abertas podem entrar em analise.',
        ]);
    }
}
