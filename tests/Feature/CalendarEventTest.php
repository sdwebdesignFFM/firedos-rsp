<?php

use App\Models\Calendar;
use App\Models\CalendarEvent;
use App\Models\Enums\CalendarEventApprovalStatus;
use App\Models\Enums\CalendarType;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Support\Carbon;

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

it('has many invitations', function () {
    $event = CalendarEvent::factory()
        ->hasInvitations(3)
        ->create();

    expect($event->invitations)->toHaveCount(3)
        ->first()->toBeInstanceOf(Invitation::class);
});

it('has a scope to get upcoming events', function () {
    $upcomingEvents = CalendarEvent::factory()
        ->create([
            'approval_status' => CalendarEventApprovalStatus::APPROVED,
            'starts_at' => now()->addDays(3),
        ]);

    $pastEvents = CalendarEvent::factory()
        ->create([
            'approval_status' => CalendarEventApprovalStatus::APPROVED,
            'starts_at' => now()->subDays(3),
        ]);

    expect(CalendarEvent::upcoming()->get())->toHaveCount(1);
});

it('has a scope to get past events', function () {
    $upcomingEvents = CalendarEvent::factory()
        ->create([
            'approval_status' => CalendarEventApprovalStatus::APPROVED,
            'starts_at' => now()->addDays(3),
        ]);

    $pastEvents = CalendarEvent::factory()
        ->create([
            'approval_status' => CalendarEventApprovalStatus::APPROVED,
            'starts_at' => now()->subDays(3),
        ]);

    expect(CalendarEvent::past()->get())->toHaveCount(1);
});

it('has a scope to get events for a user', function () {
    $user = User::factory()->create();

    CalendarEvent::factory()
        ->for($user, 'creator')
        ->create([
            'approval_status' => CalendarEventApprovalStatus::APPROVED,
        ]);

    expect(CalendarEvent::forUser($user)->get())->toHaveCount(1);
});

it('has a scope to get events between two dates', function () {
    $event = CalendarEvent::factory()
        ->create([
            'approval_status' => CalendarEventApprovalStatus::APPROVED,
            'starts_at' => now()->addDays(3),
        ]);

    expect(CalendarEvent::between(now(), now()->addDays(4))->get())->toHaveCount(1);
});

it('should convert a starts_at and ends_at to the users timezone', function () {
    Carbon::setTestNow();

    $user = User::factory()->create([
        'timezone' => 'Europe/Berlin',
    ]);

    $calendar = Calendar::factory(['type' => CalendarType::EVENT])
        ->has(CalendarEvent::factory([
            'approval_status' => CalendarEventApprovalStatus::APPROVED,
            'starts_at' => now(),
            'ends_at' => now()->addHour(),
        ]), 'events')
        ->create();

    expect($calendar->events->first()->fresh()->starts_at->timezoneName)->toBe('UTC');
    expect($calendar->events->first()->fresh()->ends_at->timezoneName)->toBe('UTC');

    $this->actingAs($user);
    expect($calendar->events->first()->fresh()->starts_at->timezoneName)->toBe('Europe/Berlin');
    expect($calendar->events->first()->fresh()->ends_at->timezoneName)->toBe('Europe/Berlin');
});

it('can be approved', function () {
    $event = CalendarEvent::factory()->create();

    $event->approve();

    expect($event->approval_status)->toBe(CalendarEventApprovalStatus::APPROVED);
});

it('can be rejected', function () {
    $event = CalendarEvent::factory()->create();

    $event->reject();

    expect($event->approval_status)->toBe(CalendarEventApprovalStatus::REJECTED);
});
