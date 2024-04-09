<?php

use App\Models\ForumThread;

it('can be published', function () {
    $admin = createAdmin();

    $thread = ForumThread::factory()
        ->forUser()
        ->create();

    $this->actingAs($thread->user)
        ->patch(route('threads.publish', $thread))
        ->assertForbidden();

    $this->actingAs($admin)
        ->patch(route('threads.publish', $thread))
        ->assertRedirect();

    $this->assertNotNull($thread->fresh()->published_at);
});
