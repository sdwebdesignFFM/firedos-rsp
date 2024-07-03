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
}
