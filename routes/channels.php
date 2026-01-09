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
        return $user->conversations->contains($id);
    }
);

// Conversation Updated
Broadcast::channel(
    'conversationForUser.{id}',
    function (User $user, $id) {
        return (int) $user->id === (int) $id;
    }
);

// Online Presence Channel
Broadcast::channel('presence.online', function ($user) {
    if ($user) {
        // Update last activity when joining
        $user->update(['last_activity_at' => now()]);

        return [
            'id' => $user->id,
            'name' => $user->name,
        ];
    }
});

// User Private Channel (for surveys, notifications, etc.)
Broadcast::channel('users.{id}', function (User $user, $id) {
    return (int) $user->id === (int) $id;
});
