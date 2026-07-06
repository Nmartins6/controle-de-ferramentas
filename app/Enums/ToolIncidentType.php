<?php

namespace App\Enums;

enum ToolIncidentType: string
{
    case Damaged = 'damaged';
    case Lost = 'lost';
    case Worn = 'worn';
    case Missing = 'missing';
    case ReplacementNeeded = 'replacement_needed';
    case ListUpdate = 'list_update';
    case Other = 'other';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(
            fn (self $type): string => $type->value,
            self::cases(),
        );
    }
}
