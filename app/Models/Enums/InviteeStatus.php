<?php

namespace App\Models\Enums;

enum InviteeStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Declined = 'declined';

    public static function values(): array
    {
        $cases = self::cases();

        return array_map(fn ($case) => $case->value, $cases);
    }
}
