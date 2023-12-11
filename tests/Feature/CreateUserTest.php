<?php

use App\Actions\CreateUser;
use App\Mail\NewUserWelcomeMail;
use App\Models\Organization;
use Illuminate\Support\Facades\Mail;

it('should create a new user as admin', function () {
    Mail::fake();
    $data = [
        'name' => 'John Doe',
        'email' => fake()->email,
        'role' => 'admin',
        'organization_id' => null,
    ];

    $user = CreateUser::run($data);

    $this->assertDatabaseHas('users', [
        'name' => $data['name'],
        'email' => $data['email'],
        'organization_id' => null
    ]);
    expect($user->hasRole('admin'))->toBeTrue();
});

it('should create a new user as staff', function () {
    Mail::fake();
    $data = [
        'name' => 'John Doe',
        'email' => fake()->email,
        'role' => 'staff',
        'organization_id' => null,
    ];

    $user = CreateUser::run($data);

    $this->assertDatabaseHas('users', [
        'name' => $data['name'],
        'email' => $data['email'],
        'organization_id' => null
    ]);
    expect($user->hasRole('staff'))->toBeTrue();
});

it('should create a new user as partner', function () {
    Mail::fake();
    $organization = Organization::factory()->create();
    $data = [
        'name' => 'John Doe',
        'email' => fake()->email,
        'role' => 'partner',
        'organization_id' => $organization->id,
    ];

    $user = CreateUser::run($data);

    $this->assertDatabaseHas('users', [
        'name' => $data['name'],
        'email' => $data['email'],
    ]);
    expect($user->organization_id)->not->toBeNull();
    expect($user->hasRole('partner'))->toBeTrue();
});

it('should notify the user for their new account', function () {
    $data = [
        'name' => 'John Doe',
        'email' => fake()->email,
        'role' => 'staff',
        'organization_id' => null,
    ];

    Mail::fake();

    $user = CreateUser::run($data);

    Mail::assertQueued(NewUserWelcomeMail::class, function ($mail) use ($user) {
        return $mail->hasTo($user->email);
    });
});

it('should encrypt the password', function () {
    $data = [
        'name' => 'John Doe',
        'email' => fake()->email,
        'role' => 'staff',
        'organization_id' => null,
    ];

    $user = CreateUser::run($data);

    // check if random password is hashed and starts with $2y$04$
    $this->assertStringStartsWith('$2y$04$', $user->password);
});
