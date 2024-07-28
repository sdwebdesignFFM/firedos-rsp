<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSolutionRequest;
use App\Models\ForumThread;

class ForumThreadSolutionController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(StoreSolutionRequest $request, ForumThread $forumThread)
    {
        $this->authorize('markAsSolved', $forumThread);

        $forumThread->solution()
            ->associate($request->post_id ?? null)
            ->save();

        return back();
    }
}
