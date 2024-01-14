<?php

namespace App\Observers;

use App\Events\ConversationUpdated;
use App\Events\MessageSent;
use App\Models\Message;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class MessageObserver implements ShouldHandleEventsAfterCommit
{
    /**
     * Handle the Message "created" event.
     */
    public function created(Message $message): void
    {
        $message->conversation->touch();
        $message->setReadByUser($message->sender);

        $message->conversation->participants
            ->where('id', '!=', $message->sender_id)
            ->each(fn ($participant) => $message->messageReads()->create([
                'user_id' => $participant->id,
                'read_at' => null,
            ]));

        broadcast(new MessageSent($message->conversation_id, $message->id))
            ->toOthers();

        broadcast(new ConversationUpdated(
            conversationId: $message->conversation_id,
            participantIds: $message->conversation->participants->pluck('id')->toArray(),
        ));
    }

    /**
     * Handle the Message "updated" event.
     */
    public function updated(Message $message): void
    {
        broadcast(new ConversationUpdated(
            conversationId: $message->conversation_id,
            participantIds: $message->conversation->participants->pluck('id')->toArray(),
        ));
    }
}
