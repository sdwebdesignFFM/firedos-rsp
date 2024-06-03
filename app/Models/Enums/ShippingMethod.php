<?php

namespace App\Models\Enums;

enum ShippingMethod: string
{
    case AIR = 'air';
    case SEA = 'sea';
    case CAR = 'Fahrzeug (organisiert Vertrieb)';
}
