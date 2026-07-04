<?php

namespace App\Application\ToolLists;

use App\Enums\EmployeeToolListStatus;
use App\Models\EmployeeToolList;

final class UpdateEmployeeToolListAction
{
    /**
     * @param  array{status: string, review_due_at?: string|null, notes?: string|null}  $data
     */
    public function execute(EmployeeToolList $list, array $data): EmployeeToolList
    {
        $list->update([
            'status' => $data['status'],
            'review_due_at' => $data['review_due_at'] ?? null,
            'notes' => $data['notes'] ?? null,
            'last_reviewed_at' => $data['status'] === EmployeeToolListStatus::Updated->value
                ? now()
                : $list->last_reviewed_at,
        ]);

        return $list;
    }
}
