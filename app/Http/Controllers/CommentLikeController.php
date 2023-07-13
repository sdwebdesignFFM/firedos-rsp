<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Like;

class CommentLikeController extends Controller
{
    public function store(Comment $comment)
    {
        $comment->like();

        return redirect()->back();
    }

    public function destroy(Comment $comment, Like $like)
    {
        $like->delete();

        return redirect()->back();
    }
}
