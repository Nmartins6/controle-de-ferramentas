<?php

namespace App\Application\ToolLists;

use App\Models\StandardToolKitItem;

final class RemoveStandardToolKitItemAction
{
    public function execute(StandardToolKitItem $item): void
    {
        $item->delete();
    }
}
