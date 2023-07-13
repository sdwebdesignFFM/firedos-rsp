<?php

use App\Models\Comment;
use App\Models\StickyNote;
use App\Models\User;

it('can update a comment', function () {
    $user = User::factory()->create();

    $stickyNote = StickyNote::factory()->create();
    $comment = Comment::factory()->create([
        'commentable_id' => $stickyNote->id,
        'commentable_type' => 'sticky_note',
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->patch(route('comments.update', $comment), [
            'body' => 'Updated comment body',
        ])
        ->assertRedirect();

    expect($comment->fresh()->body)->toEqual('Updated comment body');
    $this->assertDatabaseHas('comments', [
        'id' => $comment->id,
        'body' => 'Updated comment body',
    ]);
});

it('should not update a comment from another user', function () {
    $user = User::factory()->create();
    $anotherUser = User::factory()->create();

    $stickyNote = StickyNote::factory()->create();
    $comment = Comment::factory()->create([
        'commentable_id' => $stickyNote->id,
        'commentable_type' => 'sticky_note',
        'user_id' => $user->id,
    ]);

    $this->actingAs($anotherUser)
        ->patch(route('comments.update', $comment), [
            'body' => 'Updated comment body',
        ])
        ->assertForbidden();
});

it('can delete a comment', function () {
    $user = User::factory()->create();

    $stickyNote = StickyNote::factory()->create();
    $comment = Comment::factory()->create([
        'commentable_id' => $stickyNote->id,
        'commentable_type' => 'sticky_note',
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->delete(route('comments.destroy', $comment))
        ->assertRedirect();

    $this->assertModelMissing($comment);
});

it('should not delete a comment from another user', function () {
    $user = User::factory()->create();
    $anotherUser = User::factory()->create();

    $stickyNote = StickyNote::factory()->create();
    $comment = Comment::factory()->create([
        'commentable_id' => $stickyNote->id,
        'commentable_type' => 'sticky_note',
        'user_id' => $user->id,
    ]);

    $this->actingAs($anotherUser)
        ->delete(route('comments.destroy', $comment))
        ->assertForbidden();
});

it('can delete a comment and delete all child replies', function () {
    $user = User::factory()->create();

    $stickyNote = StickyNote::factory()->create();
    $comment = Comment::factory()->has(
        Comment::factory([
            'commentable_id' => $stickyNote->id,
            'commentable_type' => 'sticky_note',
            'user_id' => $user->id,
        ])->count(4),
        'replies'
    )->create([
        'commentable_id' => $stickyNote->id,
        'commentable_type' => 'sticky_note',
        'user_id' => $user->id,
    ]);

    $this->assertDatabaseCount('comments', 5);

    $this->actingAs($user)
        ->delete(route('comments.destroy', $comment))
        ->assertRedirect();

    $this->assertModelMissing($comment);
    $this->assertDatabaseCount('comments', 0);
});
