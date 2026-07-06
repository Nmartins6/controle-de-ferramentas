<?php

namespace App\Enums;

enum ToolDeliveryStatus: string
{
    case PendingConfirmation = 'pending_confirmation';
    case Cancelled = 'cancelled';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(
            fn (self $status): string => $status->value,
            self::cases(),
        );
    }
}
