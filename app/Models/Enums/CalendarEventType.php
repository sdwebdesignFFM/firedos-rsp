<?php

namespace App\Models\Enums;

enum CalendarEventType: string
{
    case DEFAULT = 'default';
    case WEBINAR = 'webinar';
    case TRAINING = 'training';
    case VACATION = 'vacation';

    public static function values(): array
    {
        $cases = self::cases();

        return array_map(fn ($case) => $case->value, $cases);
    }
}
