<?php

use App\Models\Calendar;
use App\Models\CalendarEvent;

it('has many events', function () {
    $calendar = Calendar::factory()
        ->has(CalendarEvent::factory()->count(3), 'events')
        ->create();

    expect($calendar->events)->toHaveCount(3);
});
