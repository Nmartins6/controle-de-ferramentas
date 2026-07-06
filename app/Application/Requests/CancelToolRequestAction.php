<?php

namespace App\Application\Requests;

use App\Enums\ToolRequestStatus;
use App\Models\ToolRequest;
use Illuminate\Validation\ValidationException;

final class CancelToolRequestAction
{
    public function execute(ToolRequest $request): ToolRequest
    {
        $this->ensurePending($request);

        $request->update([
            'status' => ToolRequestStatus::Cancelled->value,
        ]);

        return $request->refresh();
    }

    private function ensurePending(ToolRequest $request): void
    {
        if ($request->status === ToolRequestStatus::Pending->value) {
            return;
        }

        throw ValidationException::withMessages([
            'status' => 'Apenas requisicoes pendentes podem ser canceladas.',
        ]);
    }
}
