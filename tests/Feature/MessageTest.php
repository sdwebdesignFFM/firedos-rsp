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
    $user = User::factory()->create();
    $anotherUser = User::factory()->create();
    $message = Message::factory()->create();

    $message->setReadByUser($anotherUser);

    expect($message->messageReads)->toHaveCount(2);
    expect($message->messageReads->contains('user_id', $anotherUser->id))
        ->toBeTrue();
});

it('should create a message_reads record by message creation', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $message = Message::factory()->create(['sender_id' => $user->id]);

    expect($message->messageReads)->toHaveCount(1);
    expect($message->messageReads->first()->user_id)
        ->toEqual($user->id);
});
