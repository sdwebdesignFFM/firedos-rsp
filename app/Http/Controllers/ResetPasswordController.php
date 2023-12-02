<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ResetPasswordController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(User $user)
    {
        $this->authorize('reset-password', $user);
        $temporalPassword = Str::password(8);

        $user->update([
            'password' => bcrypt($temporalPassword),
            'password_changed_at' => null,
        ]);

        Mail::to($user->email)->send(
            new ResetPasswordMail($user, $temporalPassword)
        );

        return back();
    }
}
