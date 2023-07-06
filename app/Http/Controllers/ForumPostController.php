<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreForumPostRequest;
use App\Http\Requests\UpdateForumPostRequest;
use App\Models\ForumPost;
use App\Models\ForumThread;

class ForumPostController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreForumPostRequest $request, ForumThread $forumThread)
    {
        $this->authorize('create', ForumPost::class);

        $forumThread->posts()->create([
            'parent_id' => $request->safe()->parent_id,
            'user_id' => auth()->id(),
            'body' => $request->safe()->body,
        ]);

        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateForumPostRequest $request, ForumThread $forumThread, ForumPost $forumPost)
    {
        $this->authorize('update', $forumPost);

        $forumPost->update([
            'body' => $request->safe()->body,
        ]);

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ForumThread $forumThread, ForumPost $forumPost)
    {
        $this->authorize('delete', $forumPost);
        $forumPost->replies()->delete();
        $forumPost->delete();

        return redirect()->back();
    }
}
