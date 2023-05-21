<?php

namespace App\Http\Livewire\Conversation;

use App\Actions\FirstOrCreateConversation;
use App\Models\Conversation;
use App\Models\User;
use Livewire\Component;
use RuntimeException;

class ConversationComponent extends Component
{
    public int $conversationId = 0;
    public array $messages = [];

    public array $users = [];

    public string $message = '';
    public int $selectedParticipantId = 0;

    public $showConversation = false;

    protected $listeners = [
        'createNewConversation',
        'selected' => 'onSelectedUser',
    ];

    protected $rules = [
        'message' => 'required|string|max:255',
        'selectedParticipantId' => 'required|integer|exists:users,id',
    ];

    public function mount()
    {
        $this->users = User::all()->except(auth()->id())->toArray();
    }

    public function render()
    {
        return view('livewire.conversation.conversation-component');
    }

    public function createNewConversation()
    {
        $this->showConversation = true;
    }

    public function closeConversation()
    {
        $this->showConversation = false;
    }

    public function submit()
    {
        $this->validate();

        $conversation = $this->firstOrCreateConversation();
        $this->messages = $conversation->messages()->with('sender')
            ->latest()
            ->get()
            ->toArray();

        array_unshift($this->messages, $conversation->messages()->create([
            'sender_id' => auth()->id(),
            'body' => $this->message,
        ]));

        $this->reset('message');
    }

    /**
     * Check if a conversation already exists between the authenticated user and the selected participant.
     * @return Conversation
     */
    public function firstOrCreateConversation(): Conversation
    {
        return FirstOrCreateConversation::run($this->selectedParticipantId);
    }

    public function onSelectedUser($user)
    {
        $this->selectedParticipantId = $user['id'];
    }
}
