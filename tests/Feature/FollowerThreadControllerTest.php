<?php

use App\Models\ForumThread;
use App\Models\User;

it('should follow a thread', function () {
    $user = User::factory()->create();
    $thread = ForumThread::factory()->create();

    $this->actingAs($user)
        ->post(route('threads.follow.store', $thread))
        ->assertRedirect(route('threads.show', $thread));

    $this->assertDatabaseHas('forum_thread_followers', [
        'user_id' => $user->id,
        'forum_thread_id' => $thread->id,
    ]);
});

it('should unfollow a thread', function () {
    $user = User::factory()->create();
    $thread = ForumThread::factory()->create();

    $user->followedThreads()->attach($thread);

    $this->actingAs($user)
        ->delete(route('threads.follow.destroy', $thread))
        ->assertRedirect(route('threads.show', $thread));

    $this->assertDatabaseMissing('forum_thread_followers', [
        'user_id' => $user->id,
        'forum_thread_id' => $thread->id,
    ]);
});
