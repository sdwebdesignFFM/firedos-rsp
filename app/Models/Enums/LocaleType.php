<?php

namespace App\Models\Enums;

enum LocaleType: string
{
    case en_US = 'en-US';
    case de_DE = 'de-DE';
    case fr_FR = 'fr-FR';
    case es_ES = 'es-ES';
    case it_IT = 'it-IT';

    public static function values()
    {
        $cases = self::cases();

        return array_map(fn ($case) => $case->value, $cases);
    }
}
