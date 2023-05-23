<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

// Message Sent
Broadcast::channel(
    'conversation.{id}',
    function (User $user, $id) {
        ray($id);
        return $user->conversations->contains($id);
    }
);

// Conversation Updated
Broadcast::channel(
    'conversationForUser.{id}',
    function (User $user, $id) {
        ray($id);
        return (int) $user->id === (int) $id;
    }
);
