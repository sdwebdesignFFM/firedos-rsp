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
