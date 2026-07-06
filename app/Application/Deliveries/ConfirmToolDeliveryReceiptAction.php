<?php

namespace App\Application\Deliveries;

use App\Enums\EmployeeToolListItemCondition;
use App\Enums\EmployeeToolListStatus;
use App\Enums\ToolDeliveryStatus;
use App\Models\EmployeeToolList;
use App\Models\EmployeeToolListItem;
use App\Models\ToolDelivery;
use App\Models\ToolDeliveryItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class ConfirmToolDeliveryReceiptAction
{
    public function execute(ToolDelivery $delivery, User $confirmedBy): ToolDelivery
    {
        $this->ensurePendingConfirmation($delivery);

        return DB::transaction(function () use ($delivery, $confirmedBy): ToolDelivery {
            $delivery->update([
                'status' => ToolDeliveryStatus::Confirmed->value,
                'confirmed_by_user_id' => $confirmedBy->id,
                'confirmed_at' => now(),
            ]);

            $list = $this->activeListFor($delivery);

            $delivery->load('items');

            foreach ($delivery->items as $deliveryItem) {
                $this->addOrIncreaseListItem($list, $deliveryItem);
            }

            $list->update([
                'status' => EmployeeToolListStatus::Updated->value,
                'last_reviewed_at' => now(),
                'review_due_at' => null,
            ]);

            return $delivery->refresh()->load(['employeeProfile.user', 'items.toolType.category']);
        });
    }

    private function ensurePendingConfirmation(ToolDelivery $delivery): void
    {
        if ($delivery->status === ToolDeliveryStatus::PendingConfirmation->value) {
            return;
        }

        throw ValidationException::withMessages([
            'status' => 'Apenas entregas pendentes de confirmacao podem ser confirmadas.',
        ]);
    }

    private function activeListFor(ToolDelivery $delivery): EmployeeToolList
    {
        $list = $delivery->employeeProfile
            ->toolLists()
            ->active()
            ->first();

        if ($list instanceof EmployeeToolList) {
            return $list;
        }

        return $delivery->employeeProfile->toolLists()->create([
            'status' => EmployeeToolListStatus::Updated->value,
            'active' => true,
            'last_reviewed_at' => now(),
            'review_due_at' => null,
            'notes' => null,
        ]);
    }

    private function addOrIncreaseListItem(EmployeeToolList $list, ToolDeliveryItem $deliveryItem): void
    {
        $existingItem = $list->items()
            ->where('tool_type_id', $deliveryItem->tool_type_id)
            ->first();

        if ($existingItem instanceof EmployeeToolListItem) {
            $existingItem->update([
                'quantity' => (float) $existingItem->quantity + (float) $deliveryItem->quantity,
            ]);

            return;
        }

        $list->items()->create([
            'tool_type_id' => $deliveryItem->tool_type_id,
            'quantity' => $deliveryItem->quantity,
            'condition' => EmployeeToolListItemCondition::Good->value,
            'notes' => $deliveryItem->notes,
        ]);
    }
}
