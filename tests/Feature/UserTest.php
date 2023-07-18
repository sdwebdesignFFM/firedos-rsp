<?php

use App\Models\Conversation;
use App\Models\ForumPost;
use App\Models\ForumThread;
use App\Models\Invitee;
use App\Models\Message;
use App\Models\User;

it('has many messages', function () {
    $user = User::factory()->create();
    $message = Message::factory()->create(['sender_id' => $user->id]);

    expect($user->messages)->toHaveCount(1);
    expect($user->messages->first()->id)->toEqual($message->id);
});

it('belongs to many conversations', function () {
    $user = User::factory()->create();
    $conversation = Conversation::factory()->create();

    $user->conversations()->attach($conversation);

    expect($user->conversations)->toHaveCount(1);
    expect($user->conversations->first()->id)->toEqual($conversation->id);
});

it('has many messages read', function () {
    $user = User::factory()->create();
    $message = Message::factory()->create(['sender_id' => $user->id]);

    expect($user->messageReads)->toHaveCount(1);
    expect($user->messageReads->first()->id)->toEqual($message->messageReads->first()->id);
});

it('has many posts', function () {
    $user = User::factory()->create();
    $post = ForumPost::factory()->create(['user_id' => $user->id]);

    expect($user->posts)->toHaveCount(1);
    expect($user->posts->first()->id)->toEqual($post->id);
});

it('has many threads', function () {
    $user = User::factory()->create();
    $thread = ForumThread::factory()->create(['user_id' => $user->id]);

    expect($user->threads)->toHaveCount(1);
    expect($user->threads->first()->id)->toEqual($thread->id);
});

it('has many post likes', function () {
    $user = User::factory()->create();
    $post = ForumPost::factory()->create(['user_id' => $user->id]);

    $post->likes()->create(['user_id' => $user->id]);

    expect($user->likes)->toHaveCount(1);
    expect($user->likes->first()->id)->toEqual($post->likes->first()->id);
});

it('has one invitee', function () {
    $user = User::factory()->create();
    $invitee = $user->invitee()->create();

    expect($user->invitee)->toBeInstanceOf(Invitee::class);
    expect($user->invitee->id)->toEqual($invitee->id);
});
