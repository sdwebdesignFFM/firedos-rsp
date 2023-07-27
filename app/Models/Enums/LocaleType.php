<?php

namespace App\Models\Enums;

enum LocaleType: string
{
    case EN = 'EN';
    case DE = 'DE';
    case FR = 'FR';
    case ES = 'ES';
    case IT = 'IT';

    public static function values()
    {
        $cases = self::cases();

        return array_map(fn ($case) => $case->value, $cases);
    }
}
