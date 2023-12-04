<?php

namespace App\Actions;

use App\Mail\NewUserWelcomeMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Lorisleiva\Actions\Concerns\AsAction;
use Illuminate\Support\Str;

class CreateUser
{
    use AsAction;

    public function handle(array $data): User
    {
        $temporaryPassword = Str::password(10);

        $user = User::create([
            ...$data,
            'password' => bcrypt($temporaryPassword),
        ]);

        Mail::to($user)->send(new NewUserWelcomeMail($user, $temporaryPassword));

        return $user;
    }
}
