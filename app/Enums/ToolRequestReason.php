<?php

namespace App\Enums;

enum ToolRequestReason: string
{
    case NewTool = 'new_tool';
    case Replacement = 'replacement';
    case DamagedTool = 'damaged_tool';
    case LostTool = 'lost_tool';
    case ListUpdate = 'list_update';
    case Other = 'other';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(
            fn (self $reason): string => $reason->value,
            self::cases(),
        );
    }
}
