<?php

namespace App\Listeners;

use App\Events\ForumPostCreated;
use App\Notifications\NotifyUsersOfNewThreadPostsNotification;

class SendNewPostNotificationListener
{
    /**
     * Handle the event.
     */
    public function handle(ForumPostCreated $event): void
    {
        $event->forumThread
            ->followers
            ->filter(fn ($user) => $user->id !== $event->forumPost->user_id)
            ->each
            ->notify(new NotifyUsersOfNewThreadPostsNotification(
                $event->forumThread,
                $event->forumPost
            ));
    }
}
