<?php

use App\Models\Board;
use App\Models\StickyNote;
use App\Models\User;
use App\Notifications\StickyNoteApprovalRequestNotification;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\actingAs;

test('admin receives notification when sticky note requires approval', function () {
    Notification::fake();

    $admin = createAdmin();
    $board = Board::factory()->create();

    $user = User::factory()
        ->create()
        ->givePermissionTo('create notes');

    actingAs($user)
        ->post(route('sticky-notes.store', $board), [
            'type' => 'note',
            'title' => 'Test Sticky Note',
            'body' => 'Test content',
            'locale' => 'EN',
        ])
        ->assertRedirect();

    Notification::assertSentTo($admin, StickyNoteApprovalRequestNotification::class);
});

test('admin does not receive notification when sticky note is public', function () {
    Notification::fake();

    $admin = createAdmin();

    $user = User::factory()->create();
    $board = Board::factory()->create();

    $stickyNote = $board->stickyNotes()->create([
        'type' => 'note',
        'title' => 'Test Sticky Note',
        'body' => 'Test content',
        'user_id' => $user->id,
        'locale' => 'EN',
        'is_public' => true,
    ]);

    Notification::assertNotSentTo($admin, StickyNoteApprovalRequestNotification::class);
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
