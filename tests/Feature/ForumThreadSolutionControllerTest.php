<?php

use App\Models\ForumThread;

it('can mark a thread as solved by selecting a post', function () {
    $threadOwner = createPartner();
    $anotherUser = createPartner();

    $thread = ForumThread::factory()
        ->forCategory()
        ->for($threadOwner)
        ->create();

    $post = $thread->posts()->create([
        'body' => 'This is a post',
        'user_id' => $anotherUser->id,
    ]);

    $this->actingAs($anotherUser)
        ->post(route('threads.solution.store', $thread), ['post_id' => $post->id])
        ->assertForbidden();

    $this->actingAs($threadOwner)
        ->post(route('threads.solution.store', $thread), ['post_id' => $post->id])
        ->assertRedirect();

    expect($thread->fresh()->solution->id)->toEqual($post->id);
});

it('can unmark a thread as solved', function () {
    $threadOwner = createPartner();
    $anotherUser = createPartner();

    $thread = ForumThread::factory()
        ->forCategory()
        ->for($threadOwner)
        ->create();

    $post = $thread->posts()->create([
        'body' => 'This is a post',
        'user_id' => $anotherUser->id,
    ]);
    $thread->solution()->associate($post)->save();

    $this->actingAs($anotherUser)
        ->post(route('threads.solution.store', $thread), ['post_id' => null])
        ->assertForbidden();

    $this->actingAs($threadOwner)
        ->post(route('threads.solution.store', $thread), ['post_id' => null])
        ->assertRedirect();

    expect($thread->fresh()->solution)->toEqual(null);
});

it('allows admin to mark any thread as solved', function () {
    $admin = createAdmin();
    $threadOwner = createPartner();

    $thread = ForumThread::factory()
        ->forCategory()
        ->for($threadOwner)
        ->create();

    $post = $thread->posts()->create([
        'body' => 'This is a solution',
        'user_id' => createPartner()->id,
    ]);

    $this->actingAs($admin)
        ->post(route('threads.solution.store', $thread), ['post_id' => $post->id])
        ->assertRedirect();

    expect($thread->fresh()->solution->id)->toEqual($post->id);
});

it('allows admin to unmark any thread as solved', function () {
    $admin = createAdmin();
    $threadOwner = createPartner();

    $thread = ForumThread::factory()
        ->forCategory()
        ->for($threadOwner)
        ->create();

    $post = $thread->posts()->create([
        'body' => 'This is a solution',
        'user_id' => createPartner()->id,
    ]);
    $thread->solution()->associate($post)->save();

    $this->actingAs($admin)
        ->post(route('threads.solution.store', $thread), ['post_id' => null])
        ->assertRedirect();

    expect($thread->fresh()->solution)->toEqual(null);
});
