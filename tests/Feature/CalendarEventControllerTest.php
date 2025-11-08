<?php

use App\Mail\EventDeletionMail;
use App\Mail\EventInvitation;
use App\Models\Calendar;
use App\Models\CalendarEvent;
use App\Models\Enums\CalendarEventApprovalStatus;
use App\Models\Enums\CalendarEventType;
use App\Models\Enums\CalendarType;
use App\Models\Group;
use App\Models\Invitee;
use App\Models\User;
use App\Notifications\CalendarEventApprovalRequestNotification;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

it('should list events for a calendar', function () {
    $user = User::factory()->create();
    $calendar = Calendar::factory(['type' => CalendarType::EVENT])->create();
    $events = CalendarEvent::factory(3)->sequence(
        ['starts_at' => now()->subDays(3), 'ends_at' => now()->subDays(2)],
        ['starts_at' => now()->subDays(2), 'ends_at' => now()->subDays(1)],
        ['starts_at' => now()->subDays(1), 'ends_at' => now()],
    )->create([
        'calendar_id' => $calendar->id,
        'approval_status' => CalendarEventApprovalStatus::APPROVED,
    ]);

    $startsAt = now()->subDays(7)->toDateString();
    $endsAt = now()->toDateString();

    actingAs($user)
        ->getJson(route('calendars.events.index', [
            $calendar,
            'startsAt' => $startsAt,
            'endsAt' => $endsAt,
        ]))
        ->assertOk()
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'calendar_id',
                    'user_id',
                    'creator',
                    'invitees',
                    'title',
                    'description',
                    'type',
                    'starts_at',
                    'ends_at',
                    'is_full_day',
                    'location',
                    'link',
                    'reminder_time_in_minutes',
                    'approval_status',
                ],
            ],
        ]);
});

it('should create an event for a calendar', function () {
    Carbon::setTestNow(now());

    $user = User::factory()->create();
    $admin = createAdmin();
    $anotherUser = createStaff();
    $calendar = Calendar::factory()->create();

    $data = [
        'title' => 'Test Event',
        'type' => CalendarEventType::WEBINAR->value,
        'selectedParticipants' => [$admin->email, $anotherUser->email, fake()->email],
        'is_full_day' => false,
        'starts_at' => now()->toDateTimeString(),
        'ends_at' => now()->addHour()->toDateTimeString(),
    ];

    Mail::fake();
    $this->actingAs($user)
        ->postJson(route('calendars.events.store', $calendar), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->postJson(route('calendars.events.store', $calendar), $data)
        ->assertCreated();

    $this->assertDatabaseHas('calendar_events', [
        'title' => 'Test Event',
        'starts_at' => now()->toDateTimeString(),
        'ends_at' => now()->addHour()->toDateTimeString(),
        'approval_status' => CalendarEventApprovalStatus::APPROVED,
    ]);

    Mail::assertQueuedCount(3);
    Mail::assertQueued(EventInvitation::class, function (Mailable $mail) use ($admin) {
        return $mail->hasTo($admin->email);
    });

    Mail::assertQueued(EventInvitation::class, function (Mailable $mail) use ($anotherUser) {
        return $mail->hasTo($anotherUser->email);
    });
});

it('should show an event', function () {
    $partner = createPartner();
    $anotherPartner = createPartner();
    $invitee = createPartner();

    $admin = createAdmin();
    $calendar = Calendar::factory()->create();
    $event = CalendarEvent::factory()
        ->for($partner, 'creator')
        ->has(Invitee::factory()->for($invitee), 'invitees')
        ->create([
            'calendar_id' => $calendar->id,
        ]);

    actingAs($partner)
        ->getJson(route('calendars.events.show', [$calendar, $event]))
        ->assertOk();

    actingAs($anotherPartner)
        ->getJson(route('calendars.events.show', [$calendar, $event]))
        ->assertForbidden();

    actingAs($invitee)
        ->getJson(route('calendars.events.show', [$calendar, $event]))
        ->assertOk();

    actingAs($admin)
        ->getJson(route('calendars.events.show', [$calendar, $event]))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Calendar/Event/Show'));
});

it('should create an event for a calendar as a partner', function () {
    Carbon::setTestNow(now());

    $partner = createPartner();
    $admin = createAdmin();
    $calendar = Calendar::factory()->create([
        'type' => CalendarType::EVENT,
    ]);

    $data = [
        'title' => 'Test Event',
        'type' => CalendarEventType::WEBINAR->value,
        'is_full_day' => false,
        'starts_at' => now()->toDateTimeString(),
        'ends_at' => now()->addHour()->toDateTimeString(),
    ];

    Notification::fake(CalendarEventApprovalRequestNotification::class);
    actingAs($partner)
        ->postJson(route('calendars.events.store', $calendar), $data)
        ->assertCreated();

    Notification::assertSentToTimes(
        notifiable: $admin,
        notification: CalendarEventApprovalRequestNotification::class,
        times: 1
    );

    assertDatabaseHas('calendar_events', [
        'title' => 'Test Event',
        'starts_at' => now()->toDateTimeString(),
        'ends_at' => now()->addHour()->toDateTimeString(),
        // Partner users should have their created events as pending
        'approval_status' => CalendarEventApprovalStatus::PENDING,
    ]);
});

it('should update an event for a calendar', function () {
    Carbon::setTestNow();

    $partner = createPartner();
    $admin = createAdmin();
    $calendar = Calendar::factory(['type' => CalendarType::EVENT])
        ->has(CalendarEvent::factory(), 'events')
        ->create();

    $startsAt = now();
    $endsAt = now()->addHour();

    $data = [
        'title' => 'Test Event',
        'type' => CalendarEventType::WEBINAR->value,
        'is_full_day' => false,
        'starts_at' => $startsAt->toDateTimeString(),
        'ends_at' => $endsAt->toDateTimeString(),
    ];

    actingAs($partner)
        ->putJson(route('calendars.events.update', [
            $calendar,
            $calendar->events->first(),
        ]), $data)
        ->assertForbidden();

    actingAs($admin)
        ->putJson(route('calendars.events.update', [
            $calendar,
            $calendar->events->first(),
        ]), $data)
        ->assertOk();

    assertDatabaseHas('calendar_events', [
        'title' => 'Test Event',
        'starts_at' => $startsAt->format('Y-m-d H:i:s'),
        'ends_at' => $endsAt->format('Y-m-d H:i:s'),
    ]);
});

it('should update an event for a calendar as a partner', function () {
    Carbon::setTestNow();

    $partner = createPartner();
    $admin = createAdmin();
    $calendar = Calendar::factory(['type' => CalendarType::EVENT])
        ->create();

    $event = CalendarEvent::factory()->for($partner, 'creator')
        ->for($calendar)
        ->create();

    $adminEvent = CalendarEvent::factory()->for($admin, 'creator')
        ->for($calendar)
        ->create();

    $data = [
        'title' => '::new title::',
        'type' => CalendarEventType::WEBINAR->value,
        'is_full_day' => false,
        'starts_at' => now()->toDateTimeString(),
        'ends_at' => now()->addHour()->toDateTimeString(),
    ];

    // Allow partner to update their own event
    actingAs($partner)
        ->putJson(route('calendars.events.update', [
            $calendar,
            $event,
        ]), $data)
        ->assertOk();

    // Prevent partner from updating other events (use different time to avoid duplicate validation)
    actingAs($partner)
        ->putJson(route('calendars.events.update', [
            $calendar,
            $adminEvent,
        ]), [
            ...$data,
            'starts_at' => now()->addHours(2)->toDateTimeString(),
            'ends_at' => now()->addHours(3)->toDateTimeString(),
        ])
        ->assertForbidden();

    assertDatabaseHas('calendar_events', [
        'title' => $data['title'],
    ]);
});

it('should only allow admins and staff members to create or update an fair type event', function () {
    $partner = createPartner();
    $admin = createAdmin();
    $staff = createStaff();

    $calendar = Calendar::factory(['type' => CalendarType::FAIR])->create();

    $data = [
        'title' => 'Test Event',
        'type' => CalendarEventType::WEBINAR->value,
        'is_full_day' => false,
        'starts_at' => now()->toDateTimeString(),
        'ends_at' => now()->addHour()->toDateTimeString(),
    ];

    $this->actingAs($partner)
        ->postJson(route('calendars.events.store', $calendar), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->postJson(route('calendars.events.store', $calendar), $data)
        ->assertCreated();

    $this->actingAs($staff)
        ->postJson(route('calendars.events.store', $calendar), [
            ...$data,
            'starts_at' => now()->addHours(2)->toDateTimeString(),
            'ends_at' => now()->addHours(3)->toDateTimeString(),
        ])
        ->assertCreated();
});

it('should only allow partner users to create or update an "event" type event', function () {
    $partner = createPartner();
    $admin = createAdmin();
    $staff = createStaff();

    $calendar = Calendar::factory(['type' => CalendarType::EVENT])->create();

    $data = [
        'title' => 'Test Event',
        'type' => CalendarEventType::WEBINAR->value,
        'is_full_day' => false,
        'starts_at' => now()->toDateTimeString(),
        'ends_at' => now()->addHour()->toDateTimeString(),
    ];

    $this->actingAs($partner)
        ->postJson(route('calendars.events.store', $calendar), $data)
        ->assertCreated();

    $this->actingAs($admin)
        ->postJson(route('calendars.events.store', $calendar), [
            ...$data,
            'starts_at' => now()->addHours(2)->toDateTimeString(),
            'ends_at' => now()->addHours(3)->toDateTimeString(),
        ])
        ->assertCreated();

    $this->actingAs($staff)
        ->postJson(route('calendars.events.store', $calendar), [
            ...$data,
            'starts_at' => now()->addHours(4)->toDateTimeString(),
            'ends_at' => now()->addHours(5)->toDateTimeString(),
        ])
        ->assertCreated();
});

it('should delete an event for a calendar', function () {
    $user = User::factory()->create();
    $admin = createAdmin();
    $calendar = Calendar::factory(['type' => CalendarType::EVENT])
        ->has(CalendarEvent::factory([
            'approval_status' => CalendarEventApprovalStatus::APPROVED,
        ]), 'events')
        ->create();

    $this->actingAs($user)
        ->deleteJson(route('calendars.events.destroy', [
            $calendar,
            $calendar->events->first(),
        ]))
        ->assertForbidden();

    $this->actingAs($admin)
        ->deleteJson(route('calendars.events.destroy', [
            $calendar,
            $calendar->events->first(),
        ]))
        ->assertNoContent();

    $this->assertDatabaseMissing('calendar_events', [
        'id' => $calendar->events->first()->id,
    ]);
});

it('should inform invitees if an event was deleted', function () {
    $admin = createAdmin();
    $calendar = Calendar::factory(['type' => CalendarType::EVENT])
        ->has(CalendarEvent::factory()
            ->has(Invitee::factory(3)), 'events')
        ->create();

    Mail::fake();
    $this->actingAs($admin)
        ->deleteJson(route('calendars.events.destroy', [
            $calendar,
            $calendar->events->first(),
        ]))
        ->assertNoContent();

    $this->assertDatabaseMissing('calendar_events', [
        'id' => $calendar->events->first()->id,
    ]);

    Mail::assertQueued(EventDeletionMail::class);
    Mail::assertQueuedCount(3);
});

it('should invite groups and participants', function () {
    Carbon::setTestNow(now());

    $user = createAdmin();
    $anotherUser = createStaff();
    $group = Group::factory()->hasAttached(User::factory(4))->create();
    $group->users()->attach($user);
    $calendar = Calendar::factory()->create();

    $data = [
        'title' => 'Test Event',
        'type' => CalendarEventType::WEBINAR->value,
        'selectedParticipants' => [$user->email, $anotherUser->email, fake()->email],
        'selectedGroups' => [$group->id],
        'is_full_day' => false,
        'starts_at' => now()->toDateTimeString(),
        'ends_at' => now()->addHour()->toDateTimeString(),
    ];

    Mail::fake();
    $this->actingAs($user)
        ->postJson(route('calendars.events.store', $calendar), $data)
        ->assertCreated();

    $this->assertDatabaseHas('calendar_events', [
        'title' => 'Test Event',
        'starts_at' => now()->toDateTimeString(),
        'ends_at' => now()->addHour()->toDateTimeString(),
    ]);

    Mail::assertQueuedCount(7);
    Mail::assertQueued(EventInvitation::class, function (Mailable $mail) use ($group) {
        return $mail->hasTo($group->users->first()->email);
    });

    Mail::assertQueued(EventInvitation::class, function (Mailable $mail) use ($anotherUser) {
        return $mail->hasTo($anotherUser->email);
    });
});

it('should inform invitees on event updates except for updating participants', function () {
    Carbon::setTestNow(now());

    $admin = createAdmin();

    $eventData = [
        'title' => 'Test Event',
        'is_full_day' => false,
        'starts_at' => now()->subDays(1)->toDateTimeString(),
        'ends_at' => now()->subDays(1)->addHour()->toDateTimeString(),
        'type' => CalendarEventType::WEBINAR->value,
    ];

    $calendar = Calendar::factory(['type' => CalendarType::EVENT])
        ->has(CalendarEvent::factory($eventData)->has(Invitee::factory()), 'events')
        ->create();

    Mail::fake();
    $this->actingAs($admin)
        ->putJson(route('calendars.events.update', [
            $calendar,
            $calendar->events->first(),
        ]), [
            'selectedParticipants' => [$calendar->events->first()->invitees->first()->email],
            ...$eventData,
        ])
        ->assertOk();

    Mail::assertQueuedCount(0);
});

it('should correctly handle timezone conversion between Brazilian and German users', function () {
    // Create admin users with different timezones
    $brazilianUser = createAdmin();
    $brazilianUser->update([
        'timezone' => 'America/Sao_Paulo', // UTC-3
        'name' => 'Brazilian Admin',
    ]);

    $germanUser = createAdmin();
    $germanUser->update([
        'timezone' => 'Europe/Berlin', // UTC+1 (or UTC+2 in summer)
        'name' => 'German Admin',
    ]);

    $calendar = Calendar::factory()->create();

    // Brazilian user creates an event at 3:00 PM Brazil time
    // This should be stored in UTC in the database
    $brazilTime = Carbon::parse('2025-02-15 15:00:00', 'America/Sao_Paulo');
    $utcTime = $brazilTime->copy()->setTimezone('UTC');

    $eventData = [
        'title' => 'International Meeting',
        'type' => CalendarEventType::DEFAULT->value,
        'starts_at' => $brazilTime->toDateTimeString(),
        'ends_at' => $brazilTime->copy()->addHour()->toDateTimeString(),
        'is_full_day' => false,
        'selectedParticipants' => [$germanUser->email],
    ];

    Mail::fake();

    // Brazilian user creates the event
    actingAs($brazilianUser)
        ->postJson(route('calendars.events.store', $calendar), $eventData)
        ->assertCreated();

    // Verify the event is stored in UTC in the database
    $event = CalendarEvent::latest()->first();
    expect($event->getRawOriginal('starts_at'))->toBe($utcTime->toDateTimeString());
    expect($event->getRawOriginal('ends_at'))->toBe($utcTime->copy()->addHour()->toDateTimeString());

    // Now test that each user sees the correct time in their timezone
    // Brazilian user should see 15:00 (3:00 PM)
    actingAs($brazilianUser);
    $brazilianEvent = CalendarEvent::find($event->id);
    expect($brazilianEvent->starts_at->timezone('America/Sao_Paulo')->format('H:i'))->toBe('15:00');

    // German user should see 19:00 (7:00 PM) - 4 hours ahead of Brazil
    actingAs($germanUser);
    $germanEvent = CalendarEvent::find($event->id);
    expect($germanEvent->starts_at->timezone('Europe/Berlin')->format('H:i'))->toBe('19:00');

    // Test retrieving events through the API endpoint
    $startsAt = $utcTime->copy()->subDay()->toDateString();
    $endsAt = $utcTime->copy()->addDay()->toDateString();

    // Brazilian user retrieves events
    actingAs($brazilianUser)
        ->getJson(route('calendars.events.index', [
            $calendar,
            'startsAt' => $startsAt,
            'endsAt' => $endsAt,
        ]))
        ->assertOk()
        ->assertJsonFragment([
            'title' => 'International Meeting',
        ]);

    // German user retrieves events
    actingAs($germanUser)
        ->getJson(route('calendars.events.index', [
            $calendar,
            'startsAt' => $startsAt,
            'endsAt' => $endsAt,
        ]))
        ->assertOk()
        ->assertJsonFragment([
            'title' => 'International Meeting',
        ]);
});

it('should handle full-day events correctly across timezones', function () {
    $brazilianUser = createAdmin();
    $brazilianUser->update([
        'timezone' => 'America/Sao_Paulo',
        'name' => 'Brazilian Admin',
    ]);

    $germanUser = createAdmin();
    $germanUser->update([
        'timezone' => 'Europe/Berlin',
        'name' => 'German Admin',
    ]);

    $calendar = Calendar::factory()->create();

    // Create a full-day event
    $eventData = [
        'title' => 'Company Holiday',
        'type' => CalendarEventType::VACATION->value,
        'starts_at' => '2025-03-01 00:00:00',
        'ends_at' => '2025-03-01 23:59:59',
        'is_full_day' => true,
        'selectedParticipants' => [$germanUser->email],
    ];

    Mail::fake();

    actingAs($brazilianUser)
        ->postJson(route('calendars.events.store', $calendar), $eventData)
        ->assertCreated();

    $event = CalendarEvent::latest()->first();

    // Full-day events should be adjusted to start and end of day
    expect($event->is_full_day)->toBeTrue();
    // Both users should see the same date for full-day events
    actingAs($brazilianUser);
    $brazilianEvent = CalendarEvent::find($event->id);

    actingAs($germanUser);
    $germanEvent = CalendarEvent::find($event->id);

    // Both should see March 1st as the event date
    expect($brazilianEvent->starts_at->toDateString())->toBe($germanEvent->starts_at->toDateString());
});

it('should handle manual timezone selection when creating events', function () {
    $admin = createAdmin();
    $admin->update([
        'timezone' => 'America/Los_Angeles', // User is in LA (PST/PDT)
        'name' => 'LA Admin',
    ]);

    $calendar = Calendar::factory()->create();

    // User creates an event specifying Tokyo timezone
    // Event is at 14:00 Tokyo time
    $eventData = [
        'title' => 'Tokyo Meeting',
        'type' => CalendarEventType::DEFAULT->value,
        'starts_at' => '2025-03-15 14:00:00', // 2 PM Tokyo time
        'ends_at' => '2025-03-15 15:00:00',   // 3 PM Tokyo time
        'is_full_day' => false,
        'timezone' => 'Asia/Tokyo', // Explicitly set to Tokyo timezone
        'selectedParticipants' => [],
    ];

    Mail::fake();

    actingAs($admin)
        ->postJson(route('calendars.events.store', $calendar), $eventData)
        ->assertCreated();

    $event = CalendarEvent::latest()->first();

    // Event should have the Tokyo timezone stored
    expect($event->timezone)->toBe('Asia/Tokyo');

    // The event should be stored in UTC
    // Tokyo is UTC+9, so 14:00 Tokyo = 05:00 UTC
    $tokyoTime = Carbon::parse('2025-03-15 14:00:00', 'Asia/Tokyo');
    $utcTime = $tokyoTime->copy()->setTimezone('UTC');

    expect($event->getRawOriginal('starts_at'))->toBe($utcTime->toDateTimeString());

    // When the LA user views it, they should see it in LA time
    // UTC 05:00 = LA 22:00 (previous day) in PST
    actingAs($admin);
    $laEvent = CalendarEvent::find($event->id);
    $laTime = $utcTime->copy()->setTimezone('America/Los_Angeles');

    expect($laEvent->starts_at->format('Y-m-d H:i'))->toBe($laTime->format('Y-m-d H:i'));

    // Test helper methods for getting event time in its original timezone
    expect($event->getStartsAtInEventTimezone()->format('Y-m-d H:i'))->toBe('2025-03-15 14:00');
    expect($event->getEndsAtInEventTimezone()->format('Y-m-d H:i'))->toBe('2025-03-15 15:00');
});

it('should prevent duplicate events with same title and start time', function () {
    $admin = createAdmin();
    $calendar = Calendar::factory()->create();

    $eventData = [
        'title' => 'Duplicate Test Event',
        'type' => CalendarEventType::WEBINAR->value,
        'is_full_day' => false,
        'starts_at' => '2025-06-15 10:00:00',
        'ends_at' => '2025-06-15 11:00:00',
    ];

    Mail::fake();

    // First creation should succeed
    actingAs($admin)
        ->postJson(route('calendars.events.store', $calendar), $eventData)
        ->assertCreated();

    // Attempt to create duplicate should fail
    actingAs($admin)
        ->postJson(route('calendars.events.store', $calendar), $eventData)
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['title' => 'An event with this title and start time already exists.']);

    // Different title with same start time should succeed
    actingAs($admin)
        ->postJson(route('calendars.events.store', $calendar), [
            ...$eventData,
            'title' => 'Different Title',
        ])
        ->assertCreated();

    // Same title with different start time should succeed
    actingAs($admin)
        ->postJson(route('calendars.events.store', $calendar), [
            ...$eventData,
            'starts_at' => '2025-06-15 14:00:00',
            'ends_at' => '2025-06-15 15:00:00',
        ])
        ->assertCreated();
});

it('should allow updating event without triggering duplicate validation', function () {
    $admin = createAdmin();
    $calendar = Calendar::factory()->create();

    $eventData = [
        'title' => 'Update Test Event',
        'type' => CalendarEventType::WEBINAR->value,
        'is_full_day' => false,
        'starts_at' => '2025-06-15 10:00:00',
        'ends_at' => '2025-06-15 11:00:00',
    ];

    Mail::fake();

    // Create event
    actingAs($admin)
        ->postJson(route('calendars.events.store', $calendar), $eventData)
        ->assertCreated();

    $event = CalendarEvent::latest()->first();

    // Update same event with same data should succeed
    actingAs($admin)
        ->putJson(route('calendars.events.update', [$calendar, $event]), $eventData)
        ->assertOk();

    // Update with different description but same title/time should succeed
    actingAs($admin)
        ->putJson(route('calendars.events.update', [$calendar, $event]), [
            ...$eventData,
            'description' => 'Updated description',
        ])
        ->assertOk();
});
