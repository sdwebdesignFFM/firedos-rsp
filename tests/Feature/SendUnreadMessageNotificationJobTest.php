<?php

use App\Jobs\SendUnreadMessageNotificationJob;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageRead;
use App\Notifications\UnreadMessageNotification;
use Illuminate\Support\Facades\Notification;

it('sends a notification to the user if the message is unread for 15 minutes', function () {
    $sender = createAdmin();
    $anotherUser = createAdmin();
    $thirdUser = createAdmin();
    $conversation = Conversation::factory()->create();
    $conversation->participants()->attach([$sender->id, $anotherUser->id, $thirdUser->id]);

    $otherConversation = Conversation::factory()->create();
    $otherConversation->participants()->attach([$sender->id, $anotherUser->id]);

    $message = Message::factory()
        ->for($conversation)
        ->for($sender, 'sender')
        ->create();

    $messageFromOtherConversation = Message::factory()
        ->for($otherConversation)
        ->for($sender, 'sender')
        ->create();

    $this->travel(1)->minutes();
    $latestMessage = Message::factory()
        ->for($conversation)
        ->for($sender, 'sender')
        ->create();
    $latestMessageFromOtherConversation = Message::factory()
        ->for($otherConversation)
        ->for($sender, 'sender')
        ->create();

    $this->assertDatabaseCount('message_reads', 10);

    // Sender has always read his own messages
    expect(MessageRead::where('read_at', null)->get())->toHaveCount(6);

    $this->travel(31)->minutes();

    Notification::fake();
    (new SendUnreadMessageNotificationJob())->handle();

    Notification::assertSentToTimes($anotherUser, UnreadMessageNotification::class, 2);
    Notification::assertSentToTimes($thirdUser, UnreadMessageNotification::class, 1);
    Notification::assertNotSentTo($sender, UnreadMessageNotification::class);
    Notification::assertSentTimes(UnreadMessageNotification::class, 3);

    expect($anotherUser->fresh()->messageReads->whereNotNull('notified_at'))
        ->toHaveCount(4);
    expect($anotherUser->fresh()->messageReads->where('notified_at', null))
        ->toHaveCount(0);
    expect($thirdUser->fresh()->messageReads->whereNotNull('notified_at'))
        ->toHaveCount(2);
});
