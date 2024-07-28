<?php

namespace App\Models\Enums;

enum OrderStatus: string
{
    case DRAFT = 'draft';
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case DECLINED_OFFER = 'declined_offer';
    case PROCESSING = 'processing';
    case SHIPPED = 'shipped';
    case DELIVERED = 'delivered';
    case CANCELLED = 'cancelled';
    case RETURNED = 'returned';
    case REFUNDED = 'refunded';
    case DISCARDED = 'discarded';

    public static function values(): array
    {
        $cases = self::cases();
        return array_map(fn ($case) => $case->value, $cases);
    }
}
