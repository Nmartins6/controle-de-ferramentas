<?php

namespace App\Application\ToolLists;

use App\Models\EmployeeToolListItem;
use App\Models\ToolType;
use Illuminate\Validation\ValidationException;

final class UpdateEmployeeToolListItemAction
{
    /**
     * @param  array{tool_type_id: int, quantity: numeric, condition: string, notes?: string|null}  $data
     */
    public function execute(EmployeeToolListItem $item, array $data): EmployeeToolListItem
    {
        $this->ensureActiveToolType($data['tool_type_id']);

        $item->update([
            'tool_type_id' => $data['tool_type_id'],
            'quantity' => $data['quantity'],
            'condition' => $data['condition'],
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
