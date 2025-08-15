<?php

namespace App\Observers;

use App\Models\ForumPost;

class ForumPostObserver
{
    /**
     * Handle the ForumPost "created" event.
     */
    public function created(ForumPost $forumPost): void
    {
        $forumPost->thread->update(['latest_posted_at' => $forumPost->created_at]);
    }

    /**
     * Handle the ForumPost "deleted" event.
     */
    public function deleted(ForumPost $forumPost): void
    {
        $thread = $forumPost->thread;
        $latestPost = $thread->posts()->latest()->first();

        if ($latestPost) {
            $thread->update(['latest_posted_at' => $latestPost->created_at]);
        } else {
            $thread->update(['latest_posted_at' => $thread->created_at]);
        }
    }
}
