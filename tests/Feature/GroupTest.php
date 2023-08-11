<?php

use App\Models\File;
use App\Models\Group;
use App\Models\Share;
use App\Models\User;

it('has many users', function () {
    $group = Group::factory()->hasAttached(User::factory())->create();

    expect($group->users)->toHaveCount(1);
    expect($group->users->first())->toBeInstanceOf(User::class);
});

it('has many shares', function () {
    $group = Group::factory()
        ->has(Share::factory(4)->for(File::factory(), 'shareable'))
        ->create();

    expect($group->shares)->toHaveCount(4);
    expect($group->shares->first())->toBeInstanceOf(Share::class);
});
