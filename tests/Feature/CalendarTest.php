<?php

use App\Models\Calendar;
use App\Models\CalendarEvent;
use App\Models\Enums\CalendarEventApprovalStatus;
use App\Models\Enums\CalendarType;

it('has many events', function () {
    $calendar = Calendar::factory(['type' => CalendarType::EVENT])
        ->has(CalendarEvent::factory([
            'approval_status' => CalendarEventApprovalStatus::APPROVED,
        ])->count(3), 'events')
        ->create();

    expect($calendar->events)->toHaveCount(3);
});
