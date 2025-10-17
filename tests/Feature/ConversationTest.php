<?php

use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageRead;
use App\Models\User;

use function Pest\Laravel\actingAs;

it('has participants', function () {
    $conversation = Conversation::factory()
        ->has(User::factory()->count(2), 'participants')
        ->create();

    expect($conversation->participants)
        ->toHaveCount(2)
        ->not->toBeNull()
        ->first()->toBeInstanceOf(User::class);
});

it('has many messages', function () {
    $conversation = Conversation::factory()
        ->hasMessages(5)
        ->create();

    expect($conversation->messages)
        ->toHaveCount(5)
        ->first()->toBeInstanceOf(Message::class);
});

it('has many messageReads', function () {
    $conversation = Conversation::factory()
        ->hasMessages(5)
        ->create();

    expect($conversation->messageReads)
        ->toHaveCount(5)
        ->first()->toBeInstanceOf(MessageRead::class);
});

it('has latest message relation', function () {

    $conversation = Conversation::factory()
        ->create();
    $messages = Message::factory(5)->for($conversation)
        ->sequence(
            ['created_at' => now()->subDays(5)],
            ['created_at' => now()->subDays(4)],
            ['created_at' => now()->subDays(3)],
            ['created_at' => now()->subDays(2)],
            ['created_at' => now()->subDays(1)],
        )->create();

    expect($conversation->latestMessage)
        ->toBeInstanceOf(Message::class)
        ->and($conversation->latestMessage->created_at)
        ->toEqual($messages->last()->created_at);
});

it('should get all participants except the current user', function () {
    $user = User::factory()->create();
    actingAs($user);

    $conversation = Conversation::factory()
        ->has(User::factory(4), 'participants')
        ->create();

    $conversation->participants()->attach($user->id);

    $conversationWithScope = Conversation::withParticipants()->first();

    expect($conversationWithScope->participants)
        ->toHaveCount(4)
        ->each(
            fn ($participant) => $participant
                ->toBeInstanceOf(User::class)
                ->id->not->toEqual($user->id)
        );
});

it('should get the latest message with sender', function () {
    $conversation = Conversation::factory()
        ->create();

    $messages = Message::factory(5)->for($conversation)
        ->sequence(
            ['created_at' => now()->subDays(5)],
            ['created_at' => now()->subDays(4)],
            ['created_at' => now()->subDays(3)],
            ['created_at' => now()->subDays(2)],
            ['created_at' => now()->subDays(1)],
        )->create();

    expect(Conversation::withLatestMessage()->first()->latestMessage)
        ->toBeInstanceOf(Message::class)
        ->and($conversation->latestMessage->created_at)
        ->toEqual($messages->last()->created_at)
        ->and($conversation->latestMessage->sender)
        ->toBeInstanceOf(User::class);
});
