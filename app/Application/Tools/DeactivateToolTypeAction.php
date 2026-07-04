<?php

namespace App\Application\Tools;

use App\Models\ToolType;

final class DeactivateToolTypeAction
{
    public function execute(ToolType $toolType): ToolType
    {
        $toolType->update(['active' => false]);

        return $toolType;
    }
}
