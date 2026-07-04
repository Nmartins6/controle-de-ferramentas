<?php

namespace App\Application\ToolLists;

use App\Models\EmployeeToolListItem;

final class RemoveEmployeeToolListItemAction
{
    public function execute(EmployeeToolListItem $item): void
    {
        $item->delete();
    }
}
