<?php

namespace App\Application\Deliveries;

use App\Enums\ToolDeliveryStatus;
use App\Models\ToolDelivery;
use App\Models\User;
use Illuminate\Validation\ValidationException;

final class RefuseToolDeliveryReceiptAction
{
    /**
     * @param  array{refusal_reason: string}  $data
     */
    public function execute(ToolDelivery $delivery, User $refusedBy, array $data): ToolDelivery
    {
        $this->ensurePendingConfirmation($delivery);

        $delivery->update([
            'status' => ToolDeliveryStatus::Refused->value,
            'refused_by_user_id' => $refusedBy->id,
            'refused_at' => now(),
            'refusal_reason' => $data['refusal_reason'],
        ]);

        return $delivery->refresh();
    }

    private function ensurePendingConfirmation(ToolDelivery $delivery): void
    {
        if ($delivery->status === ToolDeliveryStatus::PendingConfirmation->value) {
            return;
        }

        throw ValidationException::withMessages([
            'status' => 'Apenas entregas pendentes de confirmacao podem ser recusadas.',
        ]);
    }
}
