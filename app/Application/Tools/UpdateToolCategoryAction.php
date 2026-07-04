<?php

namespace App\Application\Tools;

use App\Models\ToolCategory;

final class UpdateToolCategoryAction
{
    /**
     * @param  array{name: string, description?: string|null, active?: bool}  $data
     */
    public function execute(ToolCategory $category, array $data): ToolCategory
    {
        $category->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'active' => $data['active'] ?? $category->active,
        ]);

        return $category;
    }
}
