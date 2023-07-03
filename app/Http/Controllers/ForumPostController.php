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
    public function store(ForumThread $forumThread, StoreForumPostRequest $request)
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
    public function update(UpdateForumPostRequest $request, ForumPost $forumPost)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ForumPost $forumPost)
    {
        //
    }
}
