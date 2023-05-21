<?php

namespace App\Actions;

use App\Models\Conversation;
use Lorisleiva\Actions\Concerns\AsAction;

class FirstOrCreateConversation
{
    use AsAction;

    public function handle(int $selectedParticipantId): Conversation
    {
        return Conversation::query()
            ->whereHas('participants', function ($query) use ($selectedParticipantId) {
                $query->where([
                    'user_id' => auth()->id(),
                    'user_id' => $selectedParticipantId,
                ]);
            })->first() ?? $this->createNewConversation($selectedParticipantId);
    }

    public function createNewConversation(int $selectedParticipantId): Conversation
    {
        $conversation = Conversation::create();

        $conversation->participants()->attach([
            auth()->id(),
            $selectedParticipantId,
        ]);

        return $conversation;
    }
}
