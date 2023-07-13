<?php

use App\Models\Comment;
use App\Models\StickyNote;
use App\Models\User;

it('belongs to a user', function () {
    $stickyNote = StickyNote::factory()->create();
    $comment = Comment::factory()->create([
        'commentable_id' => $stickyNote->id,
        'commentable_type' => 'sticky_note',
    ]);

    expect($comment->user)->toBeInstanceOf(User::class);
});

it('has many replies', function () {
    $stickyNote = StickyNote::factory()->create();
    $comment = Comment::factory()->create([
        'commentable_id' => $stickyNote->id,
        'commentable_type' => 'sticky_note',
    ]);

    Comment::factory()->count(2)->create([
        'parent_id' => $comment->id,
        'commentable_id' => $stickyNote->id,
        'commentable_type' => 'sticky_note',
    ]);

    expect($comment->replies)->toHaveCount(2);
});

it('can be liked', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $stickyNote = StickyNote::factory()->create();
    $comment = Comment::factory()->create([
        'commentable_id' => $stickyNote->id,
        'commentable_type' => 'sticky_note',
    ]);

    $comment->like();

    expect($comment->likes)->toHaveCount(1);
});
