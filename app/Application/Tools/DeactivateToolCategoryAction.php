<?php

namespace App\Application\Tools;

use App\Models\ToolCategory;

final class DeactivateToolCategoryAction
{
    public function execute(ToolCategory $category): ToolCategory
    {
        $category->update(['active' => false]);

        return $category;
    }
}
