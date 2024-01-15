<?php

namespace App\Http\Controllers;

use App\Actions\ConvertTemporaryMedia;
use App\Events\ForumPostCreated;
use App\Http\Requests\StoreForumPostRequest;
use App\Http\Requests\UpdateForumPostRequest;
use App\Models\ForumPost;
use App\Models\ForumThread;
use App\Models\TemporaryMedia;
use Illuminate\Support\Facades\DB;

class ForumPostController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreForumPostRequest $request, ForumThread $forumThread)
    {
        $this->authorize('create', ForumPost::class);

        $post = $forumThread->posts()->create([
            'parent_id' => $request->safe()->parent_id,
            'user_id' => auth()->id(),
            'body' => $request->safe()->body,
        ]);

        ConvertTemporaryMedia::run($post, 'attachments', $request->draftId);

        event(new ForumPostCreated($forumThread, $post, auth()->user()));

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

        ConvertTemporaryMedia::run($forumPost, 'attachments', $request->draftId);

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ForumThread $forumThread, ForumPost $forumPost)
    {
        $this->authorize('delete', $forumPost);

        DB::transaction(function () use ($forumPost) {
            $forumPost->replies()->delete();
            $forumPost->delete();
        });

        return redirect()->back();
    }
}
