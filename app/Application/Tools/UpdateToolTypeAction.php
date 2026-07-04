<?php

namespace App\Application\Tools;

use App\Models\ToolCategory;
use App\Models\ToolType;
use Illuminate\Validation\ValidationException;

final class UpdateToolTypeAction
{
    /**
     * @param  array{
     *     tool_category_id: int,
     *     name: string,
     *     description?: string|null,
     *     unit?: string|null,
     *     active?: bool,
     *     purchase_url?: string|null,
     *     notes?: string|null
     * }  $data
     */
    public function execute(ToolType $toolType, array $data): ToolType
    {
        $this->ensureActiveCategory($data['tool_category_id']);

        $toolType->update([
            'tool_category_id' => $data['tool_category_id'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'unit' => $data['unit'] ?? 'un',
            'active' => $data['active'] ?? $toolType->active,
            'purchase_url' => $data['purchase_url'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        return $toolType;
    }

    private function ensureActiveCategory(int $categoryId): void
    {
        $categoryIsActive = ToolCategory::query()
            ->active()
            ->whereKey($categoryId)
            ->exists();

        if ($categoryIsActive) {
            return;
        }

        throw ValidationException::withMessages([
            'tool_category_id' => 'A categoria vinculada deve estar ativa.',
        ]);
    }
}
