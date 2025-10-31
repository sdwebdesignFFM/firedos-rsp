<?php

namespace App\Models\Enums;

enum RoleType: string
{
    case ADMIN = 'admin';
    case STAFF = 'staff';
    case PARTNER = 'partner';

    public static function getValues()
    {
        $cases = self::cases();

        return array_map(fn ($case) => $case->getValue(), $cases);
    }
}
