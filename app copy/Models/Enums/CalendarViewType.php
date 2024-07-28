<?php

namespace App\Models\Enums;

enum CalendarViewType: string
{
    case MONTHLY = 'monthly';
    case WEEKLY = 'weekly';
    case DAILY = 'daily';
    case UPCOMING = 'upcoming';
}
