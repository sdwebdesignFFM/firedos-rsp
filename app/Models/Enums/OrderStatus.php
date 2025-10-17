<?php

namespace App\Models\Enums;

enum OrderStatus: string
{
    case DRAFT = 'draft';
    case CONFIRMED = 'confirmed';
    case PENDING = 'pending';
    case ACCEPTED = 'accepted';
    case DECLINED = 'declined';
    case PROCESSING = 'processing';
    case SHIPPED = 'shipped';
    case DISCARDED = 'discarded';
    case CANCELLED = 'cancelled';

    public static function values(): array
    {
        $cases = self::cases();

        return array_map(fn ($case) => $case->value, $cases);
    }
}
