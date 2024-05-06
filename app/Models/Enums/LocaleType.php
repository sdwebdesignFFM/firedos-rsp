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

    // return value and label
    public static function withLabels()
    {
        $cases = self::cases();

        return array_map(fn ($case) => [
            'value' => $case->value,
            'label' => match ($case) {
                self::EN => 'English',
                self::DE => 'German',
                self::FR => 'French',
                self::ES => 'Spanish',
                self::IT => 'Italian',
            },
        ], $cases);
    }
}
