<?php

namespace App\Application\Requests;

use App\Enums\ToolRequestStatus;
use App\Models\ToolRequest;
use App\Models\User;
use Illuminate\Validation\ValidationException;

final class RejectToolRequestAction
{
    /**
     * @param  array{review_notes: string}  $data
     */
    public function execute(ToolRequest $request, User $reviewedBy, array $data): ToolRequest
    {
        $this->ensurePending($request);

        $request->update([
            'status' => ToolRequestStatus::Rejected->value,
            'reviewed_by_user_id' => $reviewedBy->id,
            'reviewed_at' => now(),
            'review_notes' => $data['review_notes'],
        ]);

        return $request->refresh();
    }

    private function ensurePending(ToolRequest $request): void
    {
        if ($request->status === ToolRequestStatus::Pending->value) {
            return;
        }

        throw ValidationException::withMessages([
            'status' => 'Apenas requisicoes pendentes podem ser recusadas.',
        ]);
    }
}
