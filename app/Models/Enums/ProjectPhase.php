<?php

namespace App\Models\Enums;

enum ProjectPhase: string
{
    case AE_AUSWAHL = 'AE Auswahl';
    case ERSTKONTAKT = 'Erstkontakt';
    case KONZEPTERSTELLUNG = 'Konzepterstellung';
    case PEC_GU_AUSWAHL = 'PEC / GU Auswahl';
    case PLANUNG = 'Planung';

    public static function values(): array
    {
        $cases = self::cases();

        return array_map(fn ($case) => $case->value, $cases);
    }
}


