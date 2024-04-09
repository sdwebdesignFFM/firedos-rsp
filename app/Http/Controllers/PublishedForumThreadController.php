<?php

namespace App\Http\Controllers;

use App\Models\ForumThread;
use Illuminate\Http\Request;

class PublishedForumThreadController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, ForumThread $forumThread)
    {
        $this->authorize('publish', $forumThread);

        $forumThread->publish();

        return back();
    }
}
