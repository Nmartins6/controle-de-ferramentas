<?php

namespace App\Application\ToolLists;

use App\Models\StandardToolKitItem;
use App\Models\ToolType;
use Illuminate\Validation\ValidationException;

final class UpdateStandardToolKitItemAction
{
    /**
     * @param  array{tool_type_id: int, quantity: numeric, required?: bool, notes?: string|null}  $data
     */
    public function execute(StandardToolKitItem $item, array $data): StandardToolKitItem
    {
        $this->ensureActiveToolType($data['tool_type_id']);

        $item->update([
            'tool_type_id' => $data['tool_type_id'],
            'quantity' => $data['quantity'],
            'required' => $data['required'] ?? $item->required,
            'notes' => $data['notes'] ?? null,
        ]);

        return $item;
    }

    private function ensureActiveToolType(int $toolTypeId): void
    {
        $toolTypeIsActive = ToolType::query()
            ->active()
            ->whereKey($toolTypeId)
            ->exists();

        if ($toolTypeIsActive) {
            return;
        }

        throw ValidationException::withMessages([
            'tool_type_id' => 'O tipo de ferramenta vinculado deve estar ativo.',
        ]);
    }
}
