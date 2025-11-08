<?php

use App\Models\CalendarEvent;
use App\Models\Enums\CalendarEventApprovalStatus;
use App\Models\Enums\InvitationStatus;
use App\Models\Invitation;
use App\Notifications\SendInvitationAcceptedNotification;
use App\Notifications\SendInvitationDeclinedNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Inertia\Testing\AssertableInertia;

it('can show an invitation as unauthenticated user with signed URL', function () {
    $invitation = Invitation::factory()
        ->for(CalendarEvent::factory([
            'approval_status' => CalendarEventApprovalStatus::APPROVED,
            'starts_at' => now()->addDays(3),
        ]), 'event')
        ->create([
            'invitation_status' => InvitationStatus::PENDING,
        ]);

    $signedUrl = URL::temporarySignedRoute(
        'invitations.show',
        $invitation->event()->first()->starts_at,
        ['invitation' => $invitation->id]
    );

    Notification::fake();
    $this->get($signedUrl)
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Calendar/Invitation/Show')
            ->has('invitation')
            ->has('invitation.event'));
});

it('cannot show invitation without signed URL', function () {
    $invitation = Invitation::factory()
        ->for(CalendarEvent::factory([
            'approval_status' => CalendarEventApprovalStatus::APPROVED,
            'starts_at' => now()->addDays(3),
        ]), 'event')
        ->create([
            'invitation_status' => InvitationStatus::PENDING,
        ]);

    $this->get(route('invitations.show', $invitation))
        ->assertForbidden();
});

it('can accept an invitation', function () {
    $invitation = Invitation::factory()
        ->for(CalendarEvent::factory([
            'approval_status' => CalendarEventApprovalStatus::APPROVED,
            'starts_at' => now()->addDays(3),
        ]), 'event')
        ->create([
            'invitation_status' => InvitationStatus::PENDING,
        ]);

    $signedUrl = URL::temporarySignedRoute(
        'invitations.show',
        $invitation->event()->first()->starts_at,
        ['invitation' => $invitation->id, 'status' => InvitationStatus::ACCEPTED->value]
    );

    Notification::fake();
    $this->patch($signedUrl)
        ->assertRedirect();

    $this->assertDatabaseHas('calendar_event_invitee', [
        'id' => $invitation->id,
        'invitation_status' => InvitationStatus::ACCEPTED,
    ]);

    Notification::assertSentTo($invitation->event->creator, SendInvitationAcceptedNotification::class);
});

it('can decline an invitation', function () {
    $invitation = Invitation::factory()
        ->for(CalendarEvent::factory([
            'approval_status' => CalendarEventApprovalStatus::APPROVED,
            'starts_at' => now()->addDays(3),
        ]), 'event')
        ->create([
            'invitation_status' => InvitationStatus::PENDING,
        ]);

    $signedUrl = URL::temporarySignedRoute(
        'invitations.show',
        $invitation->event()->first()->starts_at,
        ['invitation' => $invitation->id, 'status' => InvitationStatus::DECLINED->value]
    );

    Notification::fake();
    $this->patch($signedUrl)
        ->assertRedirect();

    $this->assertDatabaseHas('calendar_event_invitee', [
        'id' => $invitation->id,
        'invitation_status' => InvitationStatus::DECLINED,
    ]);

    Notification::assertSentTo($invitation->event->creator, SendInvitationDeclinedNotification::class);
});

it('can change from accepted to declined', function () {
    $invitation = Invitation::factory()
        ->for(CalendarEvent::factory([
            'approval_status' => CalendarEventApprovalStatus::APPROVED,
            'starts_at' => now()->addDays(3),
        ]), 'event')
        ->create([
            'invitation_status' => InvitationStatus::ACCEPTED,
        ]);

    $signedUrl = URL::temporarySignedRoute(
        'invitations.show',
        $invitation->event()->first()->starts_at,
        ['invitation' => $invitation->id, 'status' => InvitationStatus::DECLINED->value]
    );

    Notification::fake();
    $this->patch($signedUrl)
        ->assertRedirect();

    $this->assertDatabaseHas('calendar_event_invitee', [
        'id' => $invitation->id,
        'invitation_status' => InvitationStatus::DECLINED,
    ]);

    Notification::assertSentTo($invitation->event->creator, \App\Notifications\SendInvitationStatusChangedNotification::class);
});

it('can change from declined to accepted', function () {
    $invitation = Invitation::factory()
        ->for(CalendarEvent::factory([
            'approval_status' => CalendarEventApprovalStatus::APPROVED,
            'starts_at' => now()->addDays(3),
        ]), 'event')
        ->create([
            'invitation_status' => InvitationStatus::DECLINED,
        ]);

    $signedUrl = URL::temporarySignedRoute(
        'invitations.show',
        $invitation->event()->first()->starts_at,
        ['invitation' => $invitation->id, 'status' => InvitationStatus::ACCEPTED->value]
    );

    Notification::fake();
    $this->patch($signedUrl)
        ->assertRedirect();

    $this->assertDatabaseHas('calendar_event_invitee', [
        'id' => $invitation->id,
        'invitation_status' => InvitationStatus::ACCEPTED,
    ]);

    Notification::assertSentTo($invitation->event->creator, \App\Notifications\SendInvitationStatusChangedNotification::class);
});
