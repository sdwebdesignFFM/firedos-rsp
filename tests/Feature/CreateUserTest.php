<?php

use App\Actions\CreateUser;
use App\Mail\NewUserWelcomeMail;
use Illuminate\Support\Facades\Mail;

it('should create a new user', function () {
    Mail::fake();
    $data = [
        'name' => 'John Doe',
        'email' => fake()->email,
    ];

    CreateUser::run($data);

    $this->assertDatabaseHas('users', $data);
});

it('should notify the user for their new account', function () {
    $data = [
        'name' => 'John Doe',
        'email' => fake()->email,
    ];

    Mail::fake();

    $user = CreateUser::run($data);

    Mail::assertQueued(NewUserWelcomeMail::class, function ($mail) use ($user) {
        return $mail->hasTo($user->email);
    });
});
