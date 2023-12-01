<?php

use App\Models\User;
use Illuminate\Support\Facades\Mail;

it('should list users', function () {
    $user = User::factory()->create();
    $users = User::factory(5)->create();

    $this->actingAs($user)
        ->getJson(route('users.index'))
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'email',
                    'created_at',
                ],
            ],
        ])
        ->assertJsonCount(6, 'data');
});

it('can create a user', function () {
    Mail::fake();
    $user = User::factory()->create();

    $data = [
        'name' => 'John Doe',
        'email' => fake()->email,
    ];

    $this->actingAs($user)
        ->post(route('users.store'), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('users', $data);
});

it('can update a user', function () {
    $user = User::factory()->create();
    $userToUpdate = User::factory()->create();

    $data = [
        'name' => 'John Doe',
        'email' => fake()->email,
    ];

    $this->actingAs($user)
        ->put(route('users.update', $userToUpdate), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('users', $data);
});

it('can delete a user', function () {
    $user = User::factory()->create();
    $userToDelete = User::factory()->create();

    $this->actingAs($user)
        ->delete(route('users.destroy', $userToDelete))
        ->assertRedirect();

    $this->assertModelMissing($userToDelete);
});
