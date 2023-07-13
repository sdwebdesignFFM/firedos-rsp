<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\StickyNote;

class StickyNoteLikeController extends Controller
{
    public function __invoke(StickyNote $stickyNote)
    {
        $stickyNote->like();

        return back();
    }
}
