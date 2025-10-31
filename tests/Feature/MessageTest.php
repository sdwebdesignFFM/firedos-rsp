<?php

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;

it('belongs to a conversation', function () {
    $message = Message::factory()->create();

    expect($message->conversation)->toBeInstanceOf(Conversation::class);
});

it('belongs to a sender', function () {
    $message = Message::factory()->create();

    expect($message->sender)->toBeInstanceOf(User::class);
});

it('has many message reads', function () {
    $message = Message::factory()->create();

    expect($message->messageReads)->toHaveCount(1);
    expect($message->messageReads->first()->user_id)
        ->toEqual($message->messageReads->first()->user_id);
});

it('should setReadByUser', function () {
    $user = createAdmin();
    $anotherUser = createAdmin();
    $conversation = Conversation::factory()
        ->hasAttached(
            [$user, $anotherUser],
            [],
            'participants'
        )
        ->create();

    $message = Message::factory()
        ->for($conversation)
        ->for($user, 'sender')
        ->create();

    $message->setReadByUser($anotherUser);

    expect($message->messageReads)->toHaveCount(2);
    expect($message->messageReads->filter->read_at)->toHaveCount(2);
});

it('should create message_reads record by message creation for every participant', function () {
    $user = createAdmin();
    $otherUsers = User::factory()->count(3)->create();
    $conversation = Conversation::factory()
        ->hasAttached(
            [...$otherUsers, $user],
            [],
            'participants'
        )
        ->create();

    $this->actingAs($user);

    $message = Message::factory()
        ->for($conversation)
        ->create([
            'sender_id' => $user->id,
        ]);

    expect($message->messageReads)->toHaveCount(4);
    expect($message->messageReads->where('user_id', $user->id))->toHaveCount(1)->first()->read_at
        ->toBeInstanceOf(Carbon\Carbon::class);

    expect($message->messageReads()->where([
        ['user_id', '!=', $user->id],
        ['read_at', null],
    ])->get())->toHaveCount(3);
});
