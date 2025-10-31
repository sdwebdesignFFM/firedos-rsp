<?php

use App\Models\Calendar;
use App\Models\CalendarEvent;
use App\Models\Enums\CalendarEventType;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

use function Pest\Laravel\actingAs;

it('should preselect the user timezone when creating a new event', function () {
    $user = createAdmin();
    $user->update([
        'timezone' => 'Europe/Paris',
        'name' => 'Paris User',
    ]);

    $calendar = Calendar::factory()->create();

    // Create event without specifying timezone - should use user's timezone
    $eventData = [
        'title' => 'Team Meeting',
        'type' => CalendarEventType::DEFAULT->value,
        'starts_at' => '2025-05-15 14:00:00',
        'ends_at' => '2025-05-15 15:00:00',
        'is_full_day' => false,
        'timezone' => null, // null means use user's timezone
        'selectedParticipants' => [],
    ];

    Mail::fake();

    actingAs($user)
        ->postJson(route('calendars.events.store', $calendar), $eventData)
        ->assertCreated();

    $event = CalendarEvent::latest()->first();

    // Event should not have a custom timezone (null means it uses user's timezone)
    expect($event->timezone)->toBeNull();

    // The event should be stored in UTC
    // Paris is UTC+2 in May (CEST), so 14:00 Paris = 12:00 UTC
    $parisTime = Carbon::parse('2025-05-15 14:00:00', 'Europe/Paris');
    $utcTime = $parisTime->copy()->setTimezone('UTC');

    expect($event->getRawOriginal('starts_at'))->toBe($utcTime->toDateTimeString());
});

it('should allow overriding the user timezone with a manual selection', function () {
    $user = createAdmin();
    $user->update([
        'timezone' => 'America/New_York',
        'name' => 'New York User',
    ]);

    $calendar = Calendar::factory()->create();

    // User in New York creates event in London timezone
    $eventData = [
        'title' => 'London Conference',
        'type' => CalendarEventType::DEFAULT->value,
        'starts_at' => '2025-06-10 09:00:00',
        'ends_at' => '2025-06-10 17:00:00',
        'is_full_day' => false,
        'timezone' => 'Europe/London', // Override with London timezone
        'selectedParticipants' => [],
    ];

    Mail::fake();

    actingAs($user)
        ->postJson(route('calendars.events.store', $calendar), $eventData)
        ->assertCreated();

    $event = CalendarEvent::latest()->first();

    // Event should have London timezone stored
    expect($event->timezone)->toBe('Europe/London');

    // The event should be stored in UTC
    // London is UTC+1 in June (BST), so 09:00 London = 08:00 UTC
    $londonTime = Carbon::parse('2025-06-10 09:00:00', 'Europe/London');
    $utcTime = $londonTime->copy()->setTimezone('UTC');

    expect($event->getRawOriginal('starts_at'))->toBe($utcTime->toDateTimeString());
});

it('should display correct timezone label in dropdown options', function () {
    $user = createAdmin();
    $user->update([
        'timezone' => 'Asia/Tokyo',
    ]);

    actingAs($user)
        ->getJson(route('timezones.index'))
        ->assertOk()
        ->assertJsonFragment([
            'value' => null,
            'label' => 'Use my timezone (Asia/Tokyo)',
        ]);
});
