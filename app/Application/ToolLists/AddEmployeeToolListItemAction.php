<?php

namespace App\Application\ToolLists;

use App\Models\EmployeeToolList;
use App\Models\EmployeeToolListItem;
use App\Models\ToolType;
use Illuminate\Validation\ValidationException;

final class AddEmployeeToolListItemAction
{
    /**
     * @param  array{tool_type_id: int, quantity: numeric, condition: string, notes?: string|null}  $data
     */
    public function execute(EmployeeToolList $list, array $data): EmployeeToolListItem
    {
        $this->ensureActiveToolType($data['tool_type_id']);
        $this->ensureToolTypeIsNotDuplicated($list, $data['tool_type_id']);

        return $list->items()->create([
            'tool_type_id' => $data['tool_type_id'],
            'quantity' => $data['quantity'],
            'condition' => $data['condition'],
            'notes' => $data['notes'] ?? null,
        ]);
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

    private function ensureToolTypeIsNotDuplicated(EmployeeToolList $list, int $toolTypeId): void
    {
        $alreadyExists = $list->items()
            ->where('tool_type_id', $toolTypeId)
            ->exists();

        if (! $alreadyExists) {
            return;
        }

        throw ValidationException::withMessages([
            'tool_type_id' => 'Este tipo de ferramenta ja esta na lista individual.',
        ]);
    }
}
