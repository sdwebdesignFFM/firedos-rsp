<?php

namespace App\Http\Controllers;

use App\Models\ForumThread;
use Illuminate\Http\Request;

class FollowerThreadController extends Controller
{
    public function store(Request $request, ForumThread $forumThread)
    {
        $this->authorize('view', $forumThread);
        $request->user()->follow($forumThread);

        return redirect()->route('threads.show', $forumThread);
    }

    public function destroy(Request $request, ForumThread $forumThread)
    {
        $this->authorize('view', $forumThread);
        $request->user()->unfollow($forumThread);

        return redirect()->route('threads.show', $forumThread);
    }
}
