<?php

namespace App\Http\Livewire\Conversation;

use App\Events\NewMessageSent;
use App\Models\Conversation;
use Livewire\Component;

class ConversationForm extends Component
{
    public Conversation $conversation;
    public string $message;

    public function render()
    {
        return view('livewire.conversation.conversation-form');
    }

    public function sendMessage()
    {
        $this->validate([
            'message' => 'required|string|max:255',
        ]);

        event(new NewMessageSent($this->conversation, $this->message));

        $this->emit('messageSent', $this->message);
        $this->message = '';
    }
}
