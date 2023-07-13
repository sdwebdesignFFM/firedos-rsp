<?php

namespace App\Http\Controllers;

use App\Models\ForumPost;
use App\Models\ForumThread;

class ForumPostLikeController extends Controller
{
    public function __invoke(ForumThread $forumThread, ForumPost $forumPost)
    {
        $forumPost->like();

        return redirect()->back();
    }
}
