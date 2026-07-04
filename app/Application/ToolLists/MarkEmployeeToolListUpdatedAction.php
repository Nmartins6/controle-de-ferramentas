<?php

namespace App\Application\ToolLists;

use App\Enums\EmployeeToolListStatus;
use App\Models\EmployeeToolList;

final class MarkEmployeeToolListUpdatedAction
{
    public function execute(EmployeeToolList $list): EmployeeToolList
    {
        $list->update([
            'status' => EmployeeToolListStatus::Updated->value,
            'last_reviewed_at' => now(),
        ]);

        return $list;
    }
}
