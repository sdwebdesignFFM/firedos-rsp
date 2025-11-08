<?php

use App\Models\Board;
use App\Models\User;
use App\Notifications\StickyNotePublishedNotification;
use Illuminate\Support\Facades\Notification;

use function Pest\Laravel\actingAs;

test('admin can approve sticky note', function () {
    Notification::fake();

    $admin = createAdmin();
    $partner = User::factory()->create();
    $board = Board::factory()->create();

    $stickyNote = $board->stickyNotes()->create([
        'type' => 'note',
        'title' => 'Pending Sticky Note',
        'body' => 'Test content',
        'user_id' => $partner->id,
        'locale' => 'EN',
        'is_public' => false,
    ]);

    actingAs($admin)
        ->patch(route('sticky-notes.publish', $stickyNote))
        ->assertRedirect();

    $stickyNote->refresh();
    expect($stickyNote->is_public)->toBeTrue();

    Notification::assertSentTo($partner, StickyNotePublishedNotification::class);
});

test('non-admin cannot approve sticky note', function () {
    $partner = User::factory()->create()->givePermissionTo('create notes');
    $board = Board::factory()->create();

    $stickyNote = $board->stickyNotes()->create([
        'type' => 'note',
        'title' => 'Pending Sticky Note',
        'body' => 'Test content',
        'user_id' => $partner->id,
        'locale' => 'EN',
        'is_public' => false,
    ]);

    actingAs($partner)
        ->patch(route('sticky-notes.publish', $stickyNote))
        ->assertForbidden();

    $stickyNote->refresh();
    expect($stickyNote->is_public)->toBeFalse();
});

test('approved sticky note is removed from pending notifications', function () {
    $admin = createAdmin();
    $partner = User::factory()->create();
    $board = Board::factory()->create();

    $stickyNote = $board->stickyNotes()->create([
        'type' => 'note',
        'title' => 'Pending Sticky Note',
        'body' => 'Test content',
        'user_id' => $partner->id,
        'locale' => 'EN',
        'is_public' => false,
    ]);

    // Check pending approval shows in notification
    actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('pendingApprovalsCount', 1)
            ->has('pendingApprovals', 1));

    // Approve sticky note
    actingAs($admin)
        ->patch(route('sticky-notes.publish', $stickyNote));

    // Check pending approval is removed
    actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('pendingApprovalsCount', 0)
            ->has('pendingApprovals', 0));
});
