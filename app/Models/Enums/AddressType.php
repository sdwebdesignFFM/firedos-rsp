<?php

namespace App\Models\Enums;

enum AddressType: string
{
    case BILLING = 'billing';
    case SHIPPING = 'shipping';

    public static function values(): array
    {
        $cases = self::cases();

        return array_map(fn ($case) => $case->value, $cases);
    }
}
