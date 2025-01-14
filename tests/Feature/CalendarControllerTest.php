<?php

use App\Models\Calendar;
use App\Models\CalendarEvent;
use App\Models\Group;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\actingAs;

it('list all calendars', function () {
    actingAs(createAdmin())
        ->get(route('calendars.index'))
        ->assertInertia(
            fn(AssertableInertia $page) =>
            $page->component('Calendar/Index')
        );
});

it('list all calendars as json', function () {
    $calendars = Calendar::factory()->count(3)->create();

    actingAs(createAdmin())
        ->getJson(route('calendars.index'))
        ->assertJsonCount(3);
});

it('shows upcoming events', function () {
    $calendar = Calendar::factory()
        ->has(CalendarEvent::factory()->count(3), 'events')
        ->create();

    actingAs(createAdmin())
        ->get(route('calendars.show', $calendar))
        ->assertInertia(
            fn(AssertableInertia $page) =>
            $page->component('Calendar/Upcoming')
                ->has('calendar')
                ->has('monthlyEvents')
                ->has('upcomingEvents')
                ->has('date')
                ->has('selectedMonth')
                ->etc()
        );
});

it('should not show calendar to unauthorized user if it is not public', function () {
    $calendar = Calendar::factory()
        ->hasAttached(Group::factory())
        ->create();

    actingAs(createPartner())
        ->get(route('calendars.show', $calendar))
        ->assertForbidden();
});

it('can update calendar groups', function () {
    $calendar = Calendar::factory()->create();

    $groups = Group::factory(3)->create();

    actingAs(createAdmin())
        ->patch(route('calendars.update', $calendar), [
            'groupIds' => $groups->pluck('id')->toArray()
        ])
        ->assertRedirect();

    expect($calendar->groups->pluck('id')->toArray())->toEqual($groups->pluck('id')->toArray());
});
