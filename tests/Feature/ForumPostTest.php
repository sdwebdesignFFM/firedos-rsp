<?php

use App\Models\ForumPost;
use App\Models\ForumThread;
use App\Models\User;
use Illuminate\Support\Collection;

it('belongs to a thread', function () {
    $post = ForumPost::factory()
        ->forThread()
        ->create();

    expect($post->thread)->toBeInstanceOf(ForumThread::class);
});

it('belongs to a user', function () {
    $post = ForumPost::factory()
        ->forUser()
        ->create();

    expect($post->user)->toBeInstanceOf(User::class);
});

it('has replies', function () {
    $post = ForumPost::factory()
        ->hasReplies(3)
        ->forUser()
        ->create();

    expect($post->replies)->toBeInstanceOf(Collection::class);
});

it('belongs to a parent', function () {
    $post = ForumPost::factory()
        ->forParent()
        ->forUser()
        ->create();

    expect($post->parent)->toBeInstanceOf(ForumPost::class);
});
