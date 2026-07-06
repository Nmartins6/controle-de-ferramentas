<?php

namespace App\Application\Deliveries;

use App\Enums\ToolDeliveryStatus;
use App\Models\ToolDelivery;
use Illuminate\Validation\ValidationException;

final class CancelToolDeliveryAction
{
    public function execute(ToolDelivery $delivery): ToolDelivery
    {
        $this->ensurePendingConfirmation($delivery);

        $delivery->update([
            'status' => ToolDeliveryStatus::Cancelled->value,
        ]);

        return $delivery->refresh();
    }

    private function ensurePendingConfirmation(ToolDelivery $delivery): void
    {
        if ($delivery->status === ToolDeliveryStatus::PendingConfirmation->value) {
            return;
        }

        throw ValidationException::withMessages([
            'status' => 'Apenas entregas pendentes de confirmacao podem ser canceladas.',
        ]);
    }
}
