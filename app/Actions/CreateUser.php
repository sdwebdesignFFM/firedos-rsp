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
        $temporaryPassword = Str::password(14);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'organization_id' => $data['organization_id'] ?? null,
            'password' => bcrypt($temporaryPassword),
        ]);

        $user->groups()->sync($data['groupIds'] ?? []);
        $user->assignRole($data['role']);

        Mail::to($user)->send(new NewUserWelcomeMail($user, $temporaryPassword));

        return $user;
    }
}
