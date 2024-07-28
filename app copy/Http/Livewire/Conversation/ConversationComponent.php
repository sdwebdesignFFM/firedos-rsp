<?php

namespace App\Http\Livewire\Conversation;

use App\Actions\FirstOrCreateConversation;
use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Collection;
use Livewire\Component;

class ConversationComponent extends Component
{
    public int | string $conversationId;
    public Conversation | null $conversation = null;

    public Collection $messages;

    public array $users = [];

    public string $message = '';
    public int $selectedParticipantId = 0;

    public bool $showConversation = true;
    public bool $maximized = false;

    protected $rules = [
        'message' => 'required|string|max:255',
        'selectedParticipantId' => 'required|integer|exists:users,id',
    ];

    public function getListeners()
    {
        return [
            'selected' => 'onSelectedUser',
            "echo-private:conversation.{$this->conversationId},MessageSent" => 'refreshMessages',
        ];
    }

    public function mount()
    {
        $this->fetchUsers();

        if (is_string($this->conversationId)) {
            $this->conversation = null;
        } else {
            $this->fetchConversation();
        }
    }

    public function destroy()
    {
        $this->emit('destroyConversation', $this->conversationId);
    }

    public function render()
    {
        return view('livewire.conversation.conversation-component');
    }

    public function closeConversation()
    {
        $this->showConversation = false;
    }

    public function submit()
    {
        // $this->validate();

        if (!$this->conversation) {
            $this->firstOrCreateConversation();
        }

        $this->createNewMessage();

        $this->reset('message');
    }

    public function refreshMessages(array $payload)
    {
        $message = Message::with('sender')
            ->find($payload['messageId']);

        if ($message->sender_id !== auth()->id()) {
            $this->messages->prepend($message);
        }
    }

    /**
     * Check if a conversation already exists between the authenticated user and the selected participant.
     */
    public function firstOrCreateConversation(): void
    {
        $this->conversation = FirstOrCreateConversation::run($this->selectedParticipantId);

        $this->messages = $this->conversation->messages()->with('sender')
            ->latest()
            ->get();
    }

    public function onSelectedUser($user)
    {
        $this->selectedParticipantId = $user['id'];
    }

    private function fetchUsers()
    {
        $this->users = User::all()
            ->except(auth()->id())
            ->toArray();
    }

    private function fetchConversation()
    {
        $this->conversation = Conversation::with([
            'messages.sender',
            'participants'
        ])->findOrFail($this->conversationId);

        $this->messages = $this->conversation->messages()->with('sender')->latest()->get();

        $this->selectedParticipantId = $this->conversation->participants
            ->where('user_id', '!=', auth()->id())
            ->first()
            ->id;
    }

    private function createNewMessage(): void
    {
        $this->messages->prepend($this->conversation->messages()->create([
            'sender_id' => auth()->id(),
            'body' => $this->message,
        ]));
    }
}
