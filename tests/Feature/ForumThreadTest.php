<?php

use App\Models\ForumCategory;
use App\Models\ForumPost;
use App\Models\ForumThread;
use App\Models\User;
use Illuminate\Support\Collection;

it('belongs to a category', function () {
    $thread = ForumThread::factory()
        ->forCategory()
        ->create();

    expect($thread->category)->toBeInstanceOf(ForumCategory::class);
});

it('has posts', function () {
    $thread = ForumThread::factory()
        ->hasPosts(2)
        ->create();

    expect($thread->posts)->toBeInstanceOf(Collection::class)
        ->toHaveCount(2);
});

it('has a latest posts', function () {
    $thread = ForumThread::factory()
        ->hasPosts(2)
        ->create();

    expect($thread->latestPost)->toBeInstanceOf(ForumPost::class);
});

it('belongs to a user', function () {
    $thread = ForumThread::factory()
        ->hasCategory()
        ->create();

    expect($thread->user)->toBeInstanceOf(User::class);
});

it('has followers', function () {
    $thread = ForumThread::factory()
        ->hasCategory()
        ->create();

    $thread->followers()->attach(User::factory()->create());

    expect($thread->followers)->toBeInstanceOf(Collection::class)
        ->toHaveCount(1);
});

it('has a solution', function () {
    $thread = ForumThread::factory()
        ->hasCategory()
        ->create();

    $thread->solution()->associate(ForumPost::factory()->create());
    $thread->save();

    expect($thread->solution)->toBeInstanceOf(ForumPost::class);
});

it('can be pinned', function () {
    $thread = ForumThread::factory()
        ->hasCategory()
        ->create();

    $thread->pin();

    expect($thread->pinned_at)->not->toBeNull();
});

it('can be unpinned', function () {
    $thread = ForumThread::factory()
        ->hasCategory()
        ->create();

    $thread->pin();
    expect($thread->pinned_at)->not->toBeNull();

    $thread->unpin();
    expect($thread->pinned_at)->toBeNull();
});

it('can be published', function () {
    $thread = ForumThread::factory()
        ->forUser()
        ->create();

    $thread->publish();

    expect($thread->published_at)->not->toBeNull();
});

it('can be unpublished', function () {
    $thread = ForumThread::factory()
        ->forUser()
        ->published()
        ->create();

    $thread->unpublish();

    expect($thread->published_at)->toBeNull();
});
