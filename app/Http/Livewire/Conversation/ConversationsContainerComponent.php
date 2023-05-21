<?php

namespace App\Http\Livewire\Conversation;

use App\Models\Conversation;
use Illuminate\Support\Collection;
use Livewire\Component;

class ConversationsContainerComponent extends Component
{
    public bool $showConversations = false;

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
        $this->emit('openConversation', $conversation);
    }

    private function fetchConversations()
    {
        return auth()->user()
            ->conversations()
            ->withParticipants()
            ->withLatestMessage()
            ->latest()
            ->get();
    }
}
