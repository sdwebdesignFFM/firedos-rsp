<?php

namespace App\Models\Enums;

enum TradeShowRequestMaterialType: string
{
    case EXHIBIT = 'exhibit';
    case BANNER = 'banner';
    case ROLL_UP = 'roll-up';
    case BROCHURE = 'brochure';
    case FLYER = 'flyer';
    case GIVEAWAY = 'giveaway';
    case FURTHER_EQUIPMENT = 'further_equipment';

    public static function getLabel(self $type): string
    {
        return match ($type) {
            self::EXHIBIT => 'Exhibit',
            self::BANNER => 'Banner',
            self::ROLL_UP => 'Roll-Up',
            self::BROCHURE => 'Brochure',
            self::FLYER => 'Flyer',
            self::GIVEAWAY => 'Giveaway',
            self::FURTHER_EQUIPMENT => 'Further Equipment',
        };
    }
}
