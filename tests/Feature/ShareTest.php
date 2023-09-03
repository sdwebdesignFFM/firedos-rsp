<?php

use App\Models\ExternalUser;
use App\Models\File;
use App\Models\Folder;
use App\Models\Group;
use App\Models\Share;
use App\Models\User;

it('belongs to a shareable model', function () {
    $share = Share::factory()->for(File::factory(), 'shareable')->create();

    expect($share->shareable)->toBeInstanceOf(File::class);
});

it('has belongs to an owner', function () {
    $share = Share::factory()
        ->forOwner()
        ->for(File::factory(), 'shareable')
        ->create();

    expect($share->owner)->toBeInstanceOf(User::class);
});

it('has belongs to a group', function () {
    $share = Share::factory()
        ->forSharedWithGroup()
        ->for(File::factory(), 'shareable')
        ->create();

    expect($share->sharedWithGroup)->toBeInstanceOf(Group::class);
});

it('belongs to an shared user', function () {
    $share = Share::factory()
        ->forSharedWithUser()
        ->for(File::factory(), 'shareable')
        ->create();

    expect($share->sharedWithUser)->toBeInstanceOf(User::class);
});

it('belongs to an external user', function () {
    $share = Share::factory()
        ->forSharedWithExternalUser()
        ->for(File::factory(), 'shareable')
        ->create();

    expect($share->sharedWithExternalUser)->toBeInstanceOf(ExternalUser::class);
});

it('is expired when expires_at is in the past', function () {
    $share = Share::factory()->for(File::factory(), 'shareable')->create([
        'expires_at' => now()->subDay(),
    ]);

    expect($share->isExpired())->toBeTrue();
});

it('is not expired when expires_at is in the future', function () {
    $share = Share::factory()->for(File::factory(), 'shareable')->create([
        'expires_at' => now()->addDay(),
    ]);

    expect($share->isExpired())->toBeFalse();
});
