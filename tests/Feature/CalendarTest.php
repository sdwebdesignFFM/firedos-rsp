<?php

use App\Models\Calendar;
use App\Models\CalendarEvent;
use App\Models\Enums\CalendarEventApprovalStatus;
use App\Models\Enums\CalendarType;
use App\Models\Group;

it('has many events', function () {
    $calendar = Calendar::factory(['type' => CalendarType::EVENT])
        ->has(CalendarEvent::factory([
            'approval_status' => CalendarEventApprovalStatus::APPROVED,
        ])->count(3), 'events')
        ->create();

    expect($calendar->events)->toHaveCount(3);
});

it('belongs to many groups', function () {
    $calendar = Calendar::factory(['type' => CalendarType::EVENT])
        ->has(Group::factory()->count(3), 'groups')
        ->create();

    expect($calendar->groups)->toHaveCount(3);
});
