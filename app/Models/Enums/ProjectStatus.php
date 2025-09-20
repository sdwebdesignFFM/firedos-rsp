<?php

namespace App\Models\Enums;

enum ProjectStatus: string
{
    case ABGEBROCHEN = 'Abgebrochen';
    case AUFTRAG = 'Auftrag';
    case OFFEN = 'Offen';
    case VERLOREN = 'Verloren';
    case VERTAGT = 'Vertagt';

    public static function values(): array
    {
        $cases = self::cases();

        return array_map(fn ($case) => $case->value, $cases);
    }
}


