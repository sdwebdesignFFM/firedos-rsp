<?php

namespace App\Models\Enums;

enum ConversationStatus: string
{
    case OPEN = 'open';
    case CLOSED = 'closed';

    public static function getValues(): array
    {
        $values = [];

        foreach (self::cases() as $case) {
            $values[] = $case->value;
        }

        return $values;
    }
}
