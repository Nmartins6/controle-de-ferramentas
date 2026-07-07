<?php

namespace App\Application\Requests;

use App\Enums\ToolRequestStatus;
use App\Models\EmployeeProfile;
use App\Models\ToolRequest;
use App\Models\ToolType;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class CreateToolRequestAction
{
    /**
     * @param  array{employee_profile_id: int, reason: string, notes?: string|null, items: list<array{tool_type_id: int, quantity: numeric, notes?: string|null}>}  $data
     */
    public function execute(User $requestedBy, array $data): ToolRequest
    {
        $employee = EmployeeProfile::query()->findOrFail($data['employee_profile_id']);

        $this->ensureEmployeeVisibleToRequester($employee, $requestedBy);
        $this->ensureActiveEmployee($employee);
        $this->ensureActiveToolTypes($data['items']);
        $this->ensureUniqueToolTypes($data['items']);

        return DB::transaction(function () use ($requestedBy, $employee, $data): ToolRequest {
            $request = ToolRequest::query()->create([
                'employee_profile_id' => $employee->id,
                'requested_by_user_id' => $requestedBy->id,
                'status' => ToolRequestStatus::Pending->value,
                'reason' => $data['reason'],
                'notes' => $data['notes'] ?? null,
                'reviewed_by_user_id' => null,
                'reviewed_at' => null,
                'review_notes' => null,
            ]);

            foreach ($data['items'] as $item) {
                $request->items()->create([
                    'tool_type_id' => $item['tool_type_id'],
                    'quantity' => $item['quantity'],
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            return $request->load(['employeeProfile.user', 'items.toolType']);
        });
    }

    private function ensureActiveEmployee(EmployeeProfile $employee): void
    {
        if ($employee->active) {
            return;
        }

        throw ValidationException::withMessages([
            'employee_profile_id' => 'A requisicao deve pertencer a um manutentor ativo.',
        ]);
    }

    private function ensureEmployeeVisibleToRequester(EmployeeProfile $employee, User $requestedBy): void
    {
        if ($employee->isVisibleTo($requestedBy)) {
            return;
        }

        throw ValidationException::withMessages([
            'employee_profile_id' => 'Usuario nao pode criar requisicao para este manutentor.',
        ]);
    }

    /**
     * @param  list<array{tool_type_id: int, quantity: numeric, notes?: string|null}>  $items
     */
    private function ensureActiveToolTypes(array $items): void
    {
        $toolTypeIds = collect($items)
            ->pluck('tool_type_id')
            ->unique()
            ->values();

        $activeCount = ToolType::query()
            ->active()
            ->whereIn('id', $toolTypeIds)
            ->count();

        if ($activeCount === $toolTypeIds->count()) {
            return;
        }

        throw ValidationException::withMessages([
            'items' => 'Todos os itens devem usar tipos de ferramenta ativos.',
        ]);
    }

    /**
     * @param  list<array{tool_type_id: int, quantity: numeric, notes?: string|null}>  $items
     */
    private function ensureUniqueToolTypes(array $items): void
    {
        $toolTypeIds = collect($items)->pluck('tool_type_id');

        if ($toolTypeIds->count() === $toolTypeIds->unique()->count()) {
            return;
        }

        throw ValidationException::withMessages([
            'items' => 'O mesmo tipo de ferramenta nao pode aparecer mais de uma vez na requisicao.',
        ]);
    }
}
