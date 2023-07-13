<?php

namespace App\Http\Controllers;

use App\Models\Like;

class LikeController extends Controller
{
    public function __invoke(Like $like)
    {
        $like->delete();

        return back();
    }
}
