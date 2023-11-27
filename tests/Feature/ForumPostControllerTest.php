<?php

use App\Models\ForumPost;
use App\Models\ForumThread;
use App\Models\User;
use App\Notifications\NotifyUsersOfNewThreadPostsNotification;
use Illuminate\Support\Facades\Notification;

it('can store a post', function () {
    $user = User::factory()->create();
    $thread = ForumThread::factory()->create();

    $data = [
        'title' => '::title::',
        'body' => '::body::',
        'parent_id' => null,
    ];

    $this->actingAs($user)
        ->post(route('posts.store', $thread), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('forum_posts', [
        'body' => '::body::',
        'user_id' => $user->id,
    ]);
});

it('can store a reply to a post', function () {
    $user = User::factory()->create();
    $thread = ForumThread::factory()->create();
    $parentPost = ForumPost::factory()
        ->for($thread, 'thread')
        ->create();

    $data = [
        'title' => '::title::',
        'body' => '::body::',
        'parent_id' => $parentPost->id,
    ];

    $this->actingAs($user)
        ->post(route('posts.store', $thread), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('forum_posts', [
        'body' => '::body::',
        'user_id' => $user->id,
        'parent_id' => $parentPost->id,
    ]);
});

it('can update a post', function () {
    $user = User::factory()->create();
    $anotherUser = User::factory()->create();
    $thread = ForumThread::factory()->create();
    $post = ForumPost::factory()
        ->for($thread, 'thread')
        ->create([
            'user_id' => $user->id,
        ]);

    $data = [
        'body' => '::body::',
        'parent_id' => null,
    ];

    $this->actingAs($anotherUser)
        ->patch(route('posts.update', [$thread, $post]), $data)
        ->assertForbidden();

    $this->actingAs($user)
        ->patch(route('posts.update', [$thread, $post]), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('forum_posts', [
        'body' => '::body::',
        'user_id' => $user->id,
    ]);
});

it('can delete a post', function () {
    $user = User::factory()->create();
    $anotherUser = User::factory()->create();
    $thread = ForumThread::factory()
        ->has(ForumPost::factory(5), 'posts')
        ->create();

    $post = ForumPost::factory()
        ->for($thread, 'thread')
        ->create([
            'user_id' => $user->id,
        ]);

    $this->assertDatabaseCount('forum_posts', 6);

    $this->actingAs($anotherUser)
        ->delete(route('posts.destroy', [$thread, $post]))
        ->assertForbidden();

    $this->actingAs($user)
        ->delete(route('posts.destroy', [$thread, $post]))
        ->assertRedirect();

    $this->assertDatabaseCount('forum_posts', 6);
    $this->assertSoftDeleted($post);
});

it('can delete a reply', function () {
    $user = User::factory()->create();
    $anotherUser = User::factory()->create();

    $thread = ForumThread::factory()
        ->has(ForumPost::factory([
            'user_id' => $user->id,
        ])->count(5), 'posts')
        ->create();

    $firstPost = $thread->posts()->first();

    $posts = ForumPost::factory(4)
        ->for($thread, 'thread')
        ->create([
            'parent_id' => $firstPost->id,
            'user_id' => $user->id,
        ]);

    $this->assertDatabaseCount('forum_posts', 9);

    $this->actingAs($anotherUser)
        ->delete(route('posts.destroy', [$thread, $firstPost]))
        ->assertForbidden();

    $this->actingAs($user)
        ->delete(route('posts.destroy', [$thread, $firstPost]))
        ->assertRedirect();

    $this->assertDatabaseCount('forum_posts', 9);

    $posts->each(fn ($post) => $this->assertSoftDeleted($post));
});

it('should notify followers of a thread when a new post is created', function () {
    Notification::fake();

    $user = User::factory()->create();
    $followers = User::factory(5)->create();
    $thread = ForumThread::factory()->create();

    $thread->followers()->attach($followers);
    $thread->followers()->attach($user);

    $data = [
        'title' => '::title::',
        'body' => '::body::',
        'parent_id' => null,
    ];

    $this->actingAs($user)
        ->post(route('posts.store', $thread), $data)
        ->assertRedirect();

    Notification::assertSentTo(
        $followers,
        NotifyUsersOfNewThreadPostsNotification::class,
        function ($notification) use ($thread, $data) {
            return $notification->forumThread->id === $thread->id &&  $notification->forumPost->body === $data['body'];
        }
    );
    Notification::assertNotSentTo(
        $user,
        NotifyUsersOfNewThreadPostsNotification::class,
        function ($notification) use ($thread) {
            return $notification->forumThread->id === $thread->id;
        }
    );
});
