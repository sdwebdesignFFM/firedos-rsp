<?php

use App\Models\Comment;
use App\Models\StickyNote;
use App\Notifications\StickyNoteCommentedNotification;
use Illuminate\Support\Facades\Notification;

it('should store a comment for a sticky note', function () {
    $partner = createPartner();

    $stickyNote = StickyNote::factory()->create();

    $data = [
        'body' => 'This is a comment.',
        'parent_id' => null,
    ];

    $this->actingAs($partner)
        ->post(route('sticky-notes.comments.store', $stickyNote), $data)
        ->assertRedirect();

    $this->assertDatabaseCount('comments', 1);
    $this->assertDatabaseHas('comments', [
        'user_id' => $partner->id,
        'parent_id' => null,
        'body' => $data['body'],
    ]);
});

it('should store a reply for a comment', function () {
    $partner = createPartner();

    $stickyNote = StickyNote::factory()
        ->has(Comment::factory()->for($partner), 'comments')
        ->create();

    $data = [
        'body' => 'This is a comment.',
        'parent_id' => $stickyNote->comments->first()->id,
    ];

    $this->actingAs($partner)
        ->post(route('sticky-notes.comments.store', $stickyNote), $data)
        ->assertRedirect();

    $this->assertDatabaseCount('comments', 2);
    $this->assertDatabaseHas('comments', [
        'user_id' => $partner->id,
        'parent_id' => $stickyNote->comments->first()->id,
        'body' => $data['body'],
    ]);
});

it('should notify the owner about a new comment', function () {
    $admin = createAdmin();
    $partner = createPartner();

    $stickyNote = StickyNote::factory()
        ->for($admin)
        ->create();

    $data = [
        'body' => 'This is a comment.',
        'parent_id' => null,
    ];

    Notification::fake();

    $this->actingAs($partner)
        ->post(route('sticky-notes.comments.store', $stickyNote), $data)
        ->assertRedirect();

    $this->assertDatabaseCount('comments', 1);
    $this->assertDatabaseHas('comments', [
        'user_id' => $partner->id,
        'parent_id' => null,
        'body' => $data['body'],
    ]);

    Notification::assertSentTo($admin, function (StickyNoteCommentedNotification $notification) use ($partner) {
        return $notification->comment->user->is($partner) &&
            $notification->stickyNote->is($notification->comment->commentable);
    });
});
