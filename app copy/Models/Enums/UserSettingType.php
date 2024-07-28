<?php

namespace App\Models\Enums;

enum UserSettingType: string
{
    case HAS_COLLAPSED_LEFT_SIDEBAR = 'hasCollapsedLeftSidebar';
    case GET_FORUM_MAILS_ONCE_A_DAY = 'getMailForumsOnceADay';

    public static function getValues(): array
    {
        $cases = self::cases();

        return array_map(fn ($case) => $case->value, $cases);
    }
}
