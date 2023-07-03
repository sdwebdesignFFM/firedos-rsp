<?php

namespace App\Actions;

use App\Models\Conversation;
use Lorisleiva\Actions\Concerns\AsAction;

class FirstOrCreateConversation
{
    use AsAction;

    public function handle(int $selectedParticipantId, string $message): Conversation
    {
        $conversation = Conversation::query()
            ->whereHas('participants', function ($query) use ($selectedParticipantId) {
                $query->where([
                    'user_id' => auth()->id(),
                    'user_id' => $selectedParticipantId,
                ]);
            })->first() ?? $this->createNewConversation($selectedParticipantId);

        $this->createMessage($conversation, $message);

        return $conversation->load([
            'messages.sender',
            'participants' => fn ($query) => $query->where('user_id', '!=', auth()->id()),
        ]);
    }

    private function createNewConversation(int $selectedParticipantId): Conversation
    {
        $conversation = Conversation::create();

        $conversation->participants()->attach([
            auth()->id(),
            $selectedParticipantId,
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
