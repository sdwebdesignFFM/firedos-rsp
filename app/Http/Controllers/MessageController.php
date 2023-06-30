<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Models\Conversation;
use App\Models\Message;

class MessageController extends Controller
{
    public function store(Conversation $conversation, StoreMessageRequest $request)
    {
        $message = $conversation->messages()
            ->create([
                'sender_id' => auth()->id(),
                'body' => $request->safe()->message,
            ]);

        return $message->load('sender');
    }

    public function show(Conversation $conversation, Message $message)
    {
        return $message->load('sender');
    }

    public function update(Conversation $conversation, Message $message)
    {
        $message->setRead();

        return $message->load('sender');
    }
}
