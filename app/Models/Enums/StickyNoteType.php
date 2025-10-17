<?php

namespace App\Models\Enums;

enum StickyNoteType: string
{
    case NOTE = 'note';
    case NEWS = 'news';

    public static function values(): array
    {
        $cases = self::cases();

        return array_map(fn ($case) => $case->value, $cases);
    }
}
