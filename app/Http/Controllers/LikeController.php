<?php

namespace App\Http\Controllers;

use App\Models\Like;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function __invoke(Request $request, Like $like)
    {
        $like->delete();

        if ($request->hasHeader('X-No-Redirect')) {
            return response()->noContent();
        }

        return back();
    }
}
