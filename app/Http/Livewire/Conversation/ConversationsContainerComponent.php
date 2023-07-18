<?php

namespace App\Http\Livewire\Conversation;

use App\Models\Conversation;
use Illuminate\Support\Collection;
use Livewire\Component;

class ConversationsContainerComponent extends Component
{
    public bool $showConversations = false;
    public array $openConversationIds = [];

    public int $maxOpenConversations = 3;

    public function getListeners()
    {
        return [
            'destroyConversation',
            'echo-private:conversationForUser.' . auth()->id() . ',ConversationUpdated' => 'refreshConversations',
        ];
    }

    public function refreshConversations(array $payload)
    {
        //
    }

    public function render()
    {
        return view('livewire.conversation.conversations-container-component');
    }

    public function getConversationsProperty()
    {
        if ($this->showConversations) {
            return $this->fetchConversations();
        } else {
            return new Collection();
        }
    }

    public function openConversation(Conversation $conversation)
    {
        if (!in_array($conversation->id, $this->openConversationIds)) {
            $this->openConversationIds[] = $conversation->id;
        }
    }

    public function createNewConversation()
    {
        if (count($this->openConversationIds) >= $this->maxOpenConversations) {
            return;
        }

        $this->openConversationIds[] = 'new-conversation-' . uniqid();
    }

    public function destroyConversation($conversationId)
    {
        $this->openConversationIds = array_filter(
            $this->openConversationIds,
            function ($id) use ($conversationId) {
                return $id !== $conversationId;
            }
        );
    }

    private function fetchConversations()
    {
        return auth()->user()
            ->conversations()
            ->withParticipants()
            ->withLatestMessage()
            ->latest('updated_at')
            ->get();
    }
}
