<?php

namespace App\Models\Enums;

enum SurveyResponseStatus: string
{
    case Pending = 'pending';
    case Participated = 'participated';
    case Declined = 'declined';
    case RemindLater = 'remind_later';

    public static function values(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Participated => 'Participated',
            self::Declined => 'Declined',
            self::RemindLater => 'Remind Later',
        };
    }
}
