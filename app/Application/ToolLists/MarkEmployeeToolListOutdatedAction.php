<?php

namespace App\Application\ToolLists;

use App\Enums\EmployeeToolListStatus;
use App\Models\EmployeeToolList;

final class MarkEmployeeToolListOutdatedAction
{
    /**
     * @param  array{review_due_at?: string|null}  $data
     */
    public function execute(EmployeeToolList $list, array $data): EmployeeToolList
    {
        $list->update([
            'status' => EmployeeToolListStatus::Outdated->value,
            'review_due_at' => $data['review_due_at'] ?? null,
        ]);

        return $list;
    }
}
