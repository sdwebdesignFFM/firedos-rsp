<?php

namespace App\Models\Enums;

enum ShippingMethod: string
{
    case AIR = 'air';
    case SEA = 'sea';
    case CAR = 'Fahrzeug (organisiert Vertrieb)';

    public static function getLabel(ShippingMethod $shippingMethod): string
    {
        return match ($shippingMethod) {
            ShippingMethod::AIR => 'Air Freight',
            ShippingMethod::SEA => 'Sea Freight',
            ShippingMethod::CAR => 'Vehicle (organized by sales)',
        };
    }
}
