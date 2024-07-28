<?php

namespace App\Jobs;

use App\Models\MessageRead;
use App\Notifications\UnreadMessageNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendUnreadMessageNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get all message_reads where read_at is null
     * and get a user conversation pair.
     * If the message_read is older than 30 minutes, send a notification to the user
     */
    public function handle(): void
    {
        $userConversationPair = MessageRead::query()
            ->unread()
            ->notNotified()
            ->where('message_reads.created_at', '<', now()->subMinutes(30))
            ->join('messages', 'messages.id', '=', 'message_reads.message_id')
            ->join('conversations', 'conversations.id', '=', 'messages.conversation_id')
            ->select('message_reads.user_id', 'conversations.id as conversation_id')
            ->groupBy('message_reads.user_id', 'conversations.id')
            ->get();

        $userConversationPair->each(function ($pair) {
            $userId = $pair->user_id;
            $conversationId = $pair->conversation_id;

            $messageReads = MessageRead::query()
                ->with(['user', 'message', 'conversation'])
                ->where('user_id', $userId)
                ->whereHas('message', fn ($query) => $query->where('conversation_id', $conversationId))
                ->unread()
                ->notNotified()
                ->latest()
                ->get();

            $messageReads->each->update(['notified_at' => now()]);
            $messageReads->first()->user->notify(
                new UnreadMessageNotification($messageReads)
            );
        });
    }
}
