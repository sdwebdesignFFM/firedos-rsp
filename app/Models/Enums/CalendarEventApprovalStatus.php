<?php

namespace App\Models\Enums;

enum CalendarEventApprovalStatus: string
{
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case PENDING = 'pending';
}
