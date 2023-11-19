<?php

namespace App\Actions;

use App\Models\Conversation;
use Lorisleiva\Actions\Concerns\AsAction;

class FirstOrCreateConversation
{
    use AsAction;

    public function handle(array $selectedParticipantIds, string $message): Conversation
    {
        $conversation = auth()->user()
            ->conversations()
            ->whereHas('participants', function ($query) use ($selectedParticipantIds) {
                $query->whereIn('user_id', $selectedParticipantIds);
            })->first() ?? $this->createNewConversation($selectedParticipantIds);

        $this->createMessage($conversation, $message);

        return $conversation->load([
            'messages.sender',
            'latestMessage',
            'participants' => fn ($query) => $query->where('user_id', '!=', auth()->id()),
        ]);
    }

    private function createNewConversation(array $selectedParticipantIds): Conversation
    {
        $conversation = Conversation::create();

        $conversation->participants()->attach([
            auth()->id(),
            ...$selectedParticipantIds,
        ]);

        return $conversation;
    }

    private function createMessage(Conversation $conversation, string $message)
    {
        $conversation->messages()->create([
            'sender_id' => auth()->id(),
            'body' => $message,
        ]);
    }
}
