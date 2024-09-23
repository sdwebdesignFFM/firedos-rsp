<?php

use App\Models\CalendarEvent;
use App\Models\Enums\CalendarEventApprovalStatus;
use App\Models\Invitee;
use App\Models\User;

it('belongs to a user', function () {
    $invitee = Invitee::factory()->create();

    expect($invitee->user)->toBeInstanceOf(User::class);
});

it('belongs to many events', function () {
    $invitee = Invitee::factory()
        ->hasAttached(CalendarEvent::factory([
            'approval_status' => CalendarEventApprovalStatus::APPROVED,
        ]), [], 'events')
        ->create();

    expect($invitee->events)->toBeCollection()
        ->first()->toBeInstanceOf(CalendarEvent::class);
});
