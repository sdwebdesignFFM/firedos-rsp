<?php

use App\Models\ForumCategory;
use App\Models\ForumThread;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

it('should list all forum threads', function () {
    $user = User::factory()->create();
    $threads = ForumThread::factory()->count(3)->create([
        'published_at' => now(),
    ]);

    $this->actingAs($user)
        ->get(route('threads.index'))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Forum/Index')
            ->has(
                'threads.data',
                3,
                fn (AssertableInertia $page) => $page
                    ->where('id', $threads->first()->id)
                    ->where('title', $threads->first()->title)
                    ->where('body', $threads->first()->body)
                    ->etc()
            ));
});

it('should create a new unpublished forum thread', function () {
    $user = createPartner();
    $category = ForumCategory::factory()->create();

    $this->actingAs($user)
        ->post(route('threads.store'), [
            'title' => 'My first thread',
            'body' => 'This is the body of my first thread',
            'categoryId' => $category->id,
        ])
        ->assertRedirect(route('threads.show', $thread = ForumThread::first()));

    expect($thread)
        ->title->toBe('My first thread')
        ->body->toBe('This is the body of my first thread')
        ->forum_category_id->toBe($category->id)
        ->latest_posted_at->not->toBeNull()
        ->published_at->toBeNull();
});

it('should create a new published forum thread', function () {
    $user = createAdmin();
    $category = ForumCategory::factory()->create();

    $this->actingAs($user)
        ->post(route('threads.store'), [
            'title' => 'My first thread',
            'body' => 'This is the body of my first thread',
            'categoryId' => $category->id,
        ])
        ->assertRedirect(route('threads.show', $thread = ForumThread::first()));

    expect($thread)
        ->title->toBe('My first thread')
        ->body->toBe('This is the body of my first thread')
        ->forum_category_id->toBe($category->id)
        ->latest_posted_at->not->toBeNull()
        ->published_at->not->toBeNull();
});

it('should follow a new forum thread', function () {

    $user = User::factory()->create();
    $category = ForumCategory::factory()->create();
    $this->actingAs($user)
        ->post(route('threads.store'), [
            'title' => 'My first thread',
            'body' => 'This is the body of my first thread',
            'categoryId' => $category->id,
        ])
        ->assertRedirect(route('threads.show', ForumThread::first()));

    $this->assertDatabaseHas('forum_thread_followers', [
        'forum_thread_id' => ForumThread::first()->id,
        'user_id' => $user->id,
    ]);
});

it('should show a forum thread', function () {
    $user = User::factory()->create();
    $category = ForumCategory::factory()->create();
    $thread = ForumThread::factory()
        ->hasPosts(3)
        ->for($category, 'category')
        ->create([
            'user_id' => $user->id,
        ]);

    $this->actingAs($user)
        ->get(route('threads.show', $thread))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Forum/Show')
            ->has(
                'thread',
                fn (AssertableInertia $page) => $page
                    ->where('data.id', $thread->id)
                    ->where('data.title', $thread->title)
                    ->where('data.body', $thread->body)
                    ->where('data.view_count', 1)
                    ->has('data.posts', 3)
                    ->etc()
            )
            ->has('categories', 1));
});

it('should update a forum thread', function () {
    $owner = User::factory()->create();
    $anotherUser = User::factory()->create();

    $category = ForumCategory::factory()->create();

    $thread = ForumThread::factory()
        ->hasPosts(3)
        ->for($category, 'category')
        ->create([
            'user_id' => $owner->id,
        ]);

    $data = [
        'title' => 'My first thread',
        'body' => 'This is the body of my first thread',
        'categoryId' => ForumCategory::factory()->create()->id,
    ];

    $this->actingAs($anotherUser)
        ->put(route('threads.update', $thread), $data)
        ->assertForbidden();

    $this->actingAs($owner)
        ->put(route('threads.update', $thread), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('forum_threads', [
        'title' => 'My first thread',
        'body' => 'This is the body of my first thread',
        'forum_category_id' => $data['categoryId'],
    ]);
});

it('should delete a forum thread', function () {
    $user = User::factory()->create();

    $thread = ForumThread::factory()->hasPosts(3)->create([
        'user_id' => $user->id,
    ]);

    $this->assertModelExists($thread);
    $this->actingAs($user)
        ->delete(route('threads.destroy', $thread))
        ->assertRedirect(route('threads.index'));

    $this->assertSoftDeleted($thread);
    $this->assertSoftDeleted($thread->posts()->withTrashed()->first());
});
