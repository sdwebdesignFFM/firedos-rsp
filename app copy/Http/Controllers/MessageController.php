<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Http\Resources\MessageResource;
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

        return MessageResource::make($message);
    }

    public function show(Conversation $conversation, Message $message)
    {
        return MessageResource::make($message);
    }

    public function update(Conversation $conversation, Message $message)
    {
        $message->setReadByUser(auth()->user());

        return MessageResource::make($message);
    }
}
