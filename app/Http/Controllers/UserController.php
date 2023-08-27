<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __invoke(Request $request)
    {
        $validated = $this->validate($request, [
            'q' => 'required|string'
        ]);

        return UserResource::collection(
            User::search($validated['q'])
                ->orderBy('name')
                ->get()
        );
    }
}
