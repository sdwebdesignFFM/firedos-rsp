<?php

namespace App\Http\Controllers;

use App\Actions\FirstOrCreateConversation;
use App\Http\Requests\StoreConversationRequest;
use App\Http\Resources\ConversationResource;
use App\Models\Conversation;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function index(Request $request)
    {
        $this->validate($request, [
            'userIds' => 'array|nullable',
            'userIds.*' => 'exists:users,id',
        ]);

        return ConversationResource::collection(
            auth()->user()
                ?->conversations()
                ->when($request->has('userIds'), function ($query) use ($request) {
                    $query->withExactParticipants($request->userIds);
                })
                ->withParticipants()
                ->withLatestMessage()
                ->latest('updated_at')
                ->get() ?? []
        );
    }


    public function store(StoreConversationRequest $request)
    {
        $conversation = FirstOrCreateConversation::run(
            selectedParticipantIds: $request->safe()->selectedParticipantIds,
            message: $request->safe()->message
        );

        return ConversationResource::make($conversation);
    }

    public function show(Conversation $conversation)
    {
        return ConversationResource::make($conversation->load([
            'messages' => fn ($query) => $query->oldest(),
            'messages.sender',
            'participants' => fn ($query) => $query->where('user_id', '!=', auth()->id()),
        ]));
    }
}
