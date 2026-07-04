<?php

namespace App\Enums;

enum EmployeeToolListStatus: string
{
    case PendingInitialSetup = 'pending_initial_setup';
    case Updated = 'updated';
    case Outdated = 'outdated';
    case UnderReview = 'under_review';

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
