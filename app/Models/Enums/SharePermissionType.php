<?php

namespace App\Models\Enums;

enum SharePermissionType: string
{
    case READ = 'read';
    case WRITE = 'write';
    case DELETE = 'delete';

    public static function values()
    {
        $cases = self::cases();

        return array_map(fn ($case) => $case->value, $cases);
    }
}
