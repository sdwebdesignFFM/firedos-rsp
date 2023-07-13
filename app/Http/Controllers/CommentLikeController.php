<?php

namespace App\Http\Controllers;

use App\Models\Comment;

class CommentLikeController extends Controller
{
    public function __invoke(Comment $comment)
    {
        $comment->like();

        return redirect()->back();
    }
}
