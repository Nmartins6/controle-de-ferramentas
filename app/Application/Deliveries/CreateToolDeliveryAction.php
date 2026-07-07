<?php

namespace App\Application\Deliveries;

use App\Enums\ToolDeliveryStatus;
use App\Enums\ToolRequestStatus;
use App\Models\EmployeeProfile;
use App\Models\ToolDelivery;
use App\Models\ToolRequest;
use App\Models\ToolType;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class CreateToolDeliveryAction
{
    /**
     * @param  array{employee_profile_id: int, tool_request_id?: int|null, notes?: string|null, items: list<array{tool_type_id: int, quantity: numeric, notes?: string|null}>}  $data
     */
    public function execute(User $deliveredBy, array $data): ToolDelivery
    {
        $employee = EmployeeProfile::query()->findOrFail($data['employee_profile_id']);
        $toolRequest = $this->findToolRequest($data['tool_request_id'] ?? null);

        $this->ensureEmployeeVisibleToDeliverer($employee, $deliveredBy);
        $this->ensureActiveEmployee($employee);
        $this->ensureApprovedRequest($toolRequest);
        $this->ensureRequestEmployeeMatches($employee, $toolRequest);
        $this->ensureItemsMatchRequest($toolRequest, $data['items']);
        $this->ensureActiveToolTypes($data['items']);
        $this->ensureUniqueToolTypes($data['items']);

        return DB::transaction(function () use ($deliveredBy, $employee, $toolRequest, $data): ToolDelivery {
            $delivery = ToolDelivery::query()->create([
                'employee_profile_id' => $employee->id,
                'tool_request_id' => $toolRequest?->id,
                'delivered_by_user_id' => $deliveredBy->id,
                'status' => ToolDeliveryStatus::PendingConfirmation->value,
                'delivered_at' => now(),
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $delivery->items()->create([
                    'tool_type_id' => $item['tool_type_id'],
                    'quantity' => $item['quantity'],
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            return $delivery->load(['employeeProfile.user', 'deliveredBy', 'items.toolType']);
        });
    }

    private function findToolRequest(?int $toolRequestId): ?ToolRequest
    {
        if ($toolRequestId === null) {
            return null;
        }

        return ToolRequest::query()->findOrFail($toolRequestId);
    }

    private function ensureEmployeeVisibleToDeliverer(EmployeeProfile $employee, User $deliveredBy): void
    {
        if ($employee->isVisibleTo($deliveredBy)) {
            return;
        }

        throw ValidationException::withMessages([
            'employee_profile_id' => 'Usuario nao pode registrar entrega para este manutentor.',
        ]);
    }

    private function ensureActiveEmployee(EmployeeProfile $employee): void
    {
        if ($employee->active) {
            return;
        }

        throw ValidationException::withMessages([
            'employee_profile_id' => 'A entrega deve pertencer a um manutentor ativo.',
        ]);
    }

    private function ensureApprovedRequest(?ToolRequest $toolRequest): void
    {
        if ($toolRequest === null || $toolRequest->status === ToolRequestStatus::Approved->value) {
            return;
        }

        throw ValidationException::withMessages([
            'tool_request_id' => 'A entrega so pode ser criada a partir de uma requisicao aprovada.',
        ]);
    }

    private function ensureRequestEmployeeMatches(EmployeeProfile $employee, ?ToolRequest $toolRequest): void
    {
        if ($toolRequest === null || $toolRequest->employee_profile_id === $employee->id) {
            return;
        }

        throw ValidationException::withMessages([
            'employee_profile_id' => 'A entrega deve pertencer ao mesmo manutentor da requisicao.',
        ]);
    }

    /**
     * @param  list<array{tool_type_id: int, quantity: numeric, notes?: string|null}>  $items
     */
    private function ensureItemsMatchRequest(?ToolRequest $toolRequest, array $items): void
    {
        if ($toolRequest === null) {
            return;
        }

        $requestedItems = $toolRequest->items()
            ->pluck('quantity', 'tool_type_id');

        foreach ($items as $index => $item) {
            $requestedQuantity = $requestedItems->get($item['tool_type_id']);

            if ($requestedQuantity === null) {
                throw ValidationException::withMessages([
                    "items.{$index}.tool_type_id" => 'A ferramenta entregue deve existir na requisicao aprovada.',
                ]);
            }

            if ((float) $item['quantity'] > (float) $requestedQuantity) {
                throw ValidationException::withMessages([
                    "items.{$index}.quantity" => 'A quantidade entregue nao pode ser maior que a quantidade solicitada.',
                ]);
            }
        }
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
            'items' => 'O mesmo tipo de ferramenta nao pode aparecer mais de uma vez na entrega.',
        ]);
    }
}
