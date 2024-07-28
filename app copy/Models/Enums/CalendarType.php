<?php

namespace App\Models\Enums;

enum CalendarType: string
{
    case FAIR = 'fair';
    case EVENT = 'event';

    public static function values(): array
    {
        $cases = self::cases();

        return array_map(fn ($case) => $case->value, $cases);
    }
}
