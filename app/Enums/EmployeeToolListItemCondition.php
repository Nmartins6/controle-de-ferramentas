<?php

namespace App\Enums;

enum EmployeeToolListItemCondition: string
{
    case Good = 'good';
    case Worn = 'worn';
    case Damaged = 'damaged';
    case Missing = 'missing';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(
            fn (self $condition): string => $condition->value,
            self::cases(),
        );
    }
}
