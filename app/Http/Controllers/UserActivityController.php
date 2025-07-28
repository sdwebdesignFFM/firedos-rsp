<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserActivityController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->user()->update(['last_activity_at' => now()]);

        return response()->json(['success' => true]);
    }
}
