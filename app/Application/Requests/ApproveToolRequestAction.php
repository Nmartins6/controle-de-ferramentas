<?php

namespace App\Application\Requests;

use App\Enums\ToolRequestStatus;
use App\Models\ToolRequest;
use App\Models\User;
use Illuminate\Validation\ValidationException;

final class ApproveToolRequestAction
{
    public function execute(ToolRequest $request, User $reviewedBy): ToolRequest
    {
        $this->ensurePending($request);

        $request->update([
            'status' => ToolRequestStatus::Approved->value,
            'reviewed_by_user_id' => $reviewedBy->id,
            'reviewed_at' => now(),
            'review_notes' => null,
        ]);

        return $request->refresh();
    }

    private function ensurePending(ToolRequest $request): void
    {
        if ($request->status === ToolRequestStatus::Pending->value) {
            return;
        }

        throw ValidationException::withMessages([
            'status' => 'Apenas requisicoes pendentes podem ser aprovadas.',
        ]);
    }
}
