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
        ->assertInertia(fn(AssertableInertia $page) => $page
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

    $data = [
        'title' => 'Test Event',
        'type' => CalendarEventType::WEBINAR->value,
        'is_full_day' => false,
        'starts_at' => now()->toDateTimeString(),
        'ends_at' => now()->addHour()->toDateTimeString(),
    ];

    $this->actingAs($partner)
        ->putJson(route('calendars.events.update', [
            $calendar,
            $calendar->events->first()
        ]), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->putJson(route('calendars.events.update', [
            $calendar,
            $calendar->events->first()
        ]), $data)
        ->assertOk();

    $this->assertDatabaseHas('calendar_events', [
        'title' => 'Test Event',
        'starts_at' => now(),
        'ends_at' => now()->addHour(),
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
            $event
        ]), $data)
        ->assertOk();

    // Prevent partner from updating other events
    actingAs($partner)
        ->putJson(route('calendars.events.update', [
            $calendar,
            $adminEvent
        ]), $data)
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
        ->postJson(route('calendars.events.store', $calendar), $data)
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
        ->postJson(route('calendars.events.store', $calendar), $data)
        ->assertCreated();

    $this->actingAs($staff)
        ->postJson(route('calendars.events.store', $calendar), $data)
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
            $calendar->events->first()
        ]))
        ->assertForbidden();

    $this->actingAs($admin)
        ->deleteJson(route('calendars.events.destroy', [
            $calendar,
            $calendar->events->first()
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
            $calendar->events->first()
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
        'type' => CalendarEventType::WEBINAR->value
    ];

    $calendar = Calendar::factory(['type' => CalendarType::EVENT])
        ->has(CalendarEvent::factory($eventData)->has(Invitee::factory()), 'events')
        ->create();

    Mail::fake();
    $this->actingAs($admin)
        ->putJson(route('calendars.events.update', [
            $calendar,
            $calendar->events->first()
        ]), [
            'selectedParticipants' => [$calendar->events->first()->invitees->first()->email],
            ...$eventData,
        ])
        ->assertOk();

    Mail::assertQueuedCount(0);
});
