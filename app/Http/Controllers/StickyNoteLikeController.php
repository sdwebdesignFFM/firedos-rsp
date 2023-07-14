<?php

namespace App\Http\Controllers;

use App\Models\StickyNote;
use Illuminate\Http\Request;

class StickyNoteLikeController extends Controller
{
    public function __invoke(Request $request, StickyNote $stickyNote)
    {
        $like = $stickyNote->like();

        if ($request->hasHeader('X-No-Redirect')) {
            return $like;
        }

        return back();
    }
}
