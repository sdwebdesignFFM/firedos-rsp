<?php

use App\Models\Calendar;
use App\Models\CalendarEvent;
use App\Models\Enums\CalendarEventApprovalStatus;

use function Pest\Laravel\actingAs;

it('can approve an event', function () {
    $admin = createAdmin();
    $partner = createPartner();
    $calendar = Calendar::factory()->create();
    $event = CalendarEvent::factory()
        ->for($partner, 'creator')
        ->for($calendar)
        ->create();

    actingAs($partner)
        ->post(route('calendars.events.approve', [$calendar, $event]))
        ->assertForbidden();

    actingAs($admin)
        ->post(route('calendars.events.approve', [$calendar, $event]))
        ->assertRedirect();

    expect($event->refresh()->approval_status)
        ->toBe(CalendarEventApprovalStatus::APPROVED);
});

it('can approve an event via ajax', function () {
    $admin = createAdmin();
    $partner = createPartner();
    $calendar = Calendar::factory()->create();
    $event = CalendarEvent::factory()
        ->for($partner, 'creator')
        ->for($calendar)
        ->create();

    actingAs($partner)
        ->postJson(route('calendars.events.approve', [$calendar, $event]))
        ->assertForbidden();

    actingAs($admin)
        ->postJson(route('calendars.events.approve', [$calendar, $event]))
        ->assertNoContent();

    expect($event->refresh()->approval_status)
        ->toBe(CalendarEventApprovalStatus::APPROVED);
});
