<?php

use App\Models\Organization;
use App\Models\User;

it('has many users', function () {
    $organization = Organization::factory()->create();

    $users = User::factory(5)->create([
        'organization_id' => $organization->id,
    ]);

    expect($organization->users)->toHaveCount(5);
    expect($organization->users->first()->id)->toEqual($users->first()->id);
});
