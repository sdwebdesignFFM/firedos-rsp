<?php

namespace App\Models\Enums;

enum ERPScheduledOrderStatus: int
{
    case OPEN = 0;
    case PARTIAL = 1;
    case CLOSED = 2;
}
