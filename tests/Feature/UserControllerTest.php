<?php

use App\Models\User;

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
