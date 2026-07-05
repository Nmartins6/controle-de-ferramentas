<?php

namespace App\Application\ToolLists;

use App\Enums\EmployeeToolListItemCondition;
use App\Enums\EmployeeToolListStatus;
use App\Models\EmployeeProfile;
use App\Models\EmployeeToolList;
use App\Models\StandardToolKit;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class ApplyStandardToolKitToEmployeeAction
{
    public function execute(EmployeeProfile $employee): EmployeeToolList
    {
        $this->ensureActiveEmployee($employee);

        $standardKit = $this->primaryStandardKitFor($employee);

        return DB::transaction(function () use ($employee, $standardKit): EmployeeToolList {
            $list = $employee->toolLists()
                ->active()
                ->firstOrCreate([], [
                    'status' => EmployeeToolListStatus::PendingInitialSetup->value,
                    'active' => true,
                    'last_reviewed_at' => null,
                    'review_due_at' => null,
                    'notes' => null,
                ]);

            $standardKit->load('items');

            foreach ($standardKit->items as $standardItem) {
                $list->items()->updateOrCreate(
                    ['tool_type_id' => $standardItem->tool_type_id],
                    [
                        'quantity' => $standardItem->quantity,
                        'condition' => EmployeeToolListItemCondition::Good->value,
                        'notes' => $standardItem->notes,
                    ],
                );
            }

            return $list->refresh()->load(['employeeProfile.user', 'employeeProfile.position', 'items.toolType.category']);
        });
    }

    private function ensureActiveEmployee(EmployeeProfile $employee): void
    {
        if ($employee->active) {
            return;
        }

        throw ValidationException::withMessages([
            'employee_profile_id' => 'A lista padrao so pode ser aplicada a um manutentor ativo.',
        ]);
    }

    private function primaryStandardKitFor(EmployeeProfile $employee): StandardToolKit
    {
        $standardKit = StandardToolKit::query()
            ->active()
            ->primary()
            ->where('position_id', $employee->position_id)
            ->with('items')
            ->first();

        if ($standardKit instanceof StandardToolKit) {
            return $standardKit;
        }

        throw ValidationException::withMessages([
            'employee_profile_id' => 'Nao existe lista padrao principal ativa para o cargo deste manutentor.',
        ]);
    }
}
