<?php

use App\Models\Board;
use App\Models\User;
use App\Notifications\StickyNoteApprovalRequestNotification;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\actingAs;

test('admin receives notification when partner creates sticky note', function () {
    Notification::fake();

    $admin = createAdmin();
    $board = Board::factory()->create();

    // Partner user (only has 'create notes', NOT 'create news')
    $partner = User::factory()
        ->create()
        ->givePermissionTo('create notes');

    actingAs($partner)
        ->post(route('sticky-notes.store', $board), [
            'type' => 'note',
            'title' => 'Test Sticky Note',
            'body' => 'Test content',
            'locale' => 'EN',
        ])
        ->assertRedirect();

    Notification::assertSentTo($admin, StickyNoteApprovalRequestNotification::class);
});

test('admin does not receive notification when staff creates sticky note', function () {
    Notification::fake();

    $admin = createAdmin();
    $board = Board::factory()->create();

    // Staff user (has 'create news' permission, auto-approved)
    $staff = User::factory()
        ->create()
        ->givePermissionTo(['create notes', 'create news']);

    actingAs($staff)
        ->post(route('sticky-notes.store', $board), [
            'type' => 'note',
            'title' => 'Test Sticky Note',
            'body' => 'Test content',
            'locale' => 'EN',
        ])
        ->assertRedirect();

    Notification::assertNotSentTo($admin, StickyNoteApprovalRequestNotification::class);
});

test('partner sticky notes are created as pending approval', function () {
    $board = Board::factory()->create();

    $partner = User::factory()
        ->create()
        ->givePermissionTo('create notes');

    actingAs($partner)
        ->post(route('sticky-notes.store', $board), [
            'type' => 'note',
            'title' => 'Test Sticky Note',
            'body' => 'Test content',
            'locale' => 'EN',
        ])
        ->assertRedirect();

    expect($board->stickyNotes()->first()->is_public)->toBeFalse();
});

test('staff sticky notes are created as auto-approved', function () {
    $board = Board::factory()->create();

    $staff = User::factory()
        ->create()
        ->givePermissionTo(['create notes', 'create news']);

    actingAs($staff)
        ->post(route('sticky-notes.store', $board), [
            'type' => 'note',
            'title' => 'Test Sticky Note',
            'body' => 'Test content',
            'locale' => 'EN',
        ])
        ->assertRedirect();

    expect($board->stickyNotes()->first()->is_public)->toBeTrue();
});

test('pending approvals are shared to admin users', function () {
    $admin = createAdmin();
    $user = User::factory()->create();
    $board = Board::factory()->create();

    $board->stickyNotes()->create([
        'type' => 'note',
        'title' => 'Pending Sticky Note',
        'body' => 'Test content',
        'user_id' => $user->id,
        'locale' => 'EN',
        'is_public' => false,
    ]);

    actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->where('pendingApprovalsCount', 1)
            ->has('pendingApprovals', 1));
});
