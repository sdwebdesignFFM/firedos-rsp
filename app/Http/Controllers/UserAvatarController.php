<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserAvatarRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UserAvatarController extends Controller
{
    public function store(UserAvatarRequest $request, User $user)
    {
        $this->authorize('update', $user);

        $user->addMediaFromRequest('avatar')
            ->toMediaCollection('avatar');

        return back();
    }

    public function destroy(Request $request, User $user)
    {
        $this->authorize('update', $user);
        $user->clearMediaCollection('avatar');

        return back();
    }
}
