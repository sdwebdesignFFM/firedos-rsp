<?php

namespace App\Http\Controllers;

use App\Models\ForumPost;
use App\Models\ForumThread;
use App\Models\Like;

class ForumPostLikeController extends Controller
{
    public function store(ForumThread $forumThread, ForumPost $forumPost)
    {
        $forumPost->like();

        return redirect()->back();
    }

    public function destroy(ForumThread $forumThread, ForumPost $forumPost, Like $like)
    {
        $like->delete();

        return redirect()->back();
    }
}
