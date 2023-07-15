<?php

use App\Models\Calendar;
use App\Models\CalendarEvent;
use App\Models\User;

it('belongs to a calendar', function () {
    $event = CalendarEvent::factory()->create();

    expect($event->calendar)->toBeInstanceOf(Calendar::class);
});

it('belongs to a user', function () {
    $event = CalendarEvent::factory()->create();

    expect($event->creator)->toBeInstanceOf(User::class);
});

it('has many invitees', function () {
    $event = CalendarEvent::factory()
        ->hasInvitees(3)
        ->create();

    expect($event->invitees)->toHaveCount(3);
});

it('has a scope to get upcoming events', function () {
    $upcomingEvents = CalendarEvent::factory()
        ->create([
            'starts_at' => now()->addDays(3),
        ]);

    $pastEvents = CalendarEvent::factory()
        ->create([
            'starts_at' => now()->subDays(3),
        ]);

    expect(CalendarEvent::upcoming()->get())->toHaveCount(1);
});

it('has a scope to get past events', function () {
    $upcomingEvents = CalendarEvent::factory()
        ->create([
            'starts_at' => now()->addDays(3),
        ]);

    $pastEvents = CalendarEvent::factory()
        ->create([
            'starts_at' => now()->subDays(3),
        ]);

    expect(CalendarEvent::past()->get())->toHaveCount(1);
});

it('has a scope to get events for a user', function () {
    $user = User::factory()->create();

    CalendarEvent::factory()
        ->for($user, 'creator')
        ->create();

    expect(CalendarEvent::forUser($user)->get())->toHaveCount(1);
});
