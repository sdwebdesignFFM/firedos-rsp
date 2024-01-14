<?php

use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageRead;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

it('belongs to a message', function () {
    $messageRead = MessageRead::factory()->create();

    expect($messageRead)
        ->message->toBeInstanceOf(Message::class)
        ->user_id->toBe($messageRead->message->sender_id);
});

it('belongs to a user', function () {
    $messageRead = MessageRead::factory()->create();

    expect($messageRead)
        ->user->toBeInstanceOf(User::class);
});

it('belongs to a conversation', function () {
    $messageRead = MessageRead::factory()->create();

    expect($messageRead)
        ->conversation->toBeInstanceOf(Conversation::class);
});

it('has a scope to get unread message reads', function () {
    $messageRead = MessageRead::factory()->create(['read_at' => null]);
    $otherMessageReads = MessageRead::factory(3)->create(['read_at' => now()]);

    expect(MessageRead::unread()->get())->toHaveCount(1);
});

it('has a scope to get read message reads', function () {
    // We need to disable events here because the Message::created() creates a message read for each participant
    Model::withoutEvents(function () {
        $messageRead = MessageRead::factory()->create(['read_at' => now()]);
        $otherMessageReads = MessageRead::factory(3)->create(['read_at' => null]);
    });

    expect(MessageRead::read()->get())->toHaveCount(1);
});

it('has a scope to get message reads that have not been notified', function () {
    // We need to disable events here because the Message::created() creates a message read for each participant
    Model::withoutEvents(function () {
        $messageRead = MessageRead::factory()->create(['notified_at' => null]);
        $otherMessageReads = MessageRead::factory(3)->create(['notified_at' => now()]);
    });
    expect(MessageRead::notNotified()->get())->toHaveCount(1);
});

it('has a scope to get message reads for a user', function () {
    $admin = createAdmin();
    $messageRead = MessageRead::factory()->create(['user_id' => $admin->id]);
    $otherMessageReads = MessageRead::factory(3)->create();

    expect(MessageRead::forUser($admin)->get())->toHaveCount(1);
});
