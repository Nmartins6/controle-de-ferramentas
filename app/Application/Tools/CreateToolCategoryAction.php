<?php

namespace App\Application\Tools;

use App\Models\ToolCategory;

final class CreateToolCategoryAction
{
    /**
     * @param  array{name: string, description?: string|null}  $data
     */
    public function execute(array $data): ToolCategory
    {
        return ToolCategory::query()->create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'active' => true,
        ]);
    }
}
