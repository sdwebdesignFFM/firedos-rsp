<?php

use App\Mail\EventInvitation;
use App\Models\Calendar;
use App\Models\Enums\CalendarEventType;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

it('should list events for a calendar', function () {
    $user = User::factory()->create();
    $calendar = Calendar::factory()->hasEvents(3)->create();

    $this->actingAs($user)
        ->getJson(route('calendars.events.index', $calendar))
        ->assertOk()
        ->assertJsonCount(3);
});

it('should create an event for a calendar', function () {
    Carbon::setTestNow(now());

    $user = createAdmin();
    $anotherUser = createStaff();
    $calendar = Calendar::factory()->create();

    $data = [
        'title' => 'Test Event',
        'type' => CalendarEventType::WEBINAR->value,
        'selectedParticipants' => [$user->email, $anotherUser->email, fake()->email],
        'starts_at' => now(),
        'ends_at' => now()->addHour(),
    ];

    Mail::fake();
    $this->actingAs($user)
        ->post(route('calendars.events.store', $calendar), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('calendar_events', [
        'title' => 'Test Event',
        'starts_at' => now(),
        'ends_at' => now()->addHour(),
    ]);

    Mail::assertQueuedCount(3);
    Mail::assertQueued(EventInvitation::class, function (Mailable $mail) use ($user, $anotherUser) {
        return $mail->hasTo($user->email)
            && $mail->hasTo($anotherUser->email);
    });
});

it('should update an event for a calendar', function () {
    Carbon::setTestNow();

    $user = User::factory()->create();
    $calendar = Calendar::factory()->hasEvents(1)->create();

    $this->actingAs($user)
        ->put(route('calendars.events.update', [
            $calendar, $calendar->events->first()
        ]), [
            'title' => 'Test Event',
            'type' => CalendarEventType::WEBINAR->value,
            'starts_at' => now(),
            'ends_at' => now()->addHour(),
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('calendar_events', [
        'title' => 'Test Event',
        'starts_at' => now(),
        'ends_at' => now()->addHour(),
    ]);
});

it('should delete an event for a calendar', function () {
    $user = User::factory()->create();
    $calendar = Calendar::factory()->hasEvents(1)->create();

    $this->actingAs($user)
        ->delete(route('calendars.events.destroy', [
            $calendar, $calendar->events->first()
        ]))
        ->assertRedirect();

    $this->assertDatabaseMissing('calendar_events', [
        'id' => $calendar->events->first()->id,
    ]);
});
