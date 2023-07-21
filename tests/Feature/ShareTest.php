<?php

use App\Models\ExternalUser;
use App\Models\File;
use App\Models\Folder;
use App\Models\Group;
use App\Models\Share;
use App\Models\User;

it('belongs to a file', function () {
    $share = Share::factory()->forFile()->create();

    expect($share->file)->toBeInstanceOf(File::class);
});

it('has belongs to a folder', function () {
    $share = Share::factory()->forFolder()->create();

    expect($share->folder)->toBeInstanceOf(Folder::class);
});

it('has belongs to an owner', function () {
    $share = Share::factory()->forOwner()->create();

    expect($share->owner)->toBeInstanceOf(User::class);
});

it('has belongs to a group', function () {
    $share = Share::factory()->forSharedWithGroup()->create();

    expect($share->sharedWithGroup)->toBeInstanceOf(Group::class);
});

it('has belongs to a user', function () {
    $share = Share::factory()->forSharedWithUser()->create();

    expect($share->sharedWithUser)->toBeInstanceOf(User::class);
});

it('has belongs to an external user', function () {
    $share = Share::factory()->forSharedWithExternalUser()->create();

    expect($share->sharedWithExternalUser)->toBeInstanceOf(ExternalUser::class);
});

it('is expired when expires_at is in the past', function () {
    $share = Share::factory()->create([
        'expires_at' => now()->subDay(),
    ]);

    expect($share->isExpired())->toBeTrue();
});

it('is not expired when expires_at is in the future', function () {
    $share = Share::factory()->create([
        'expires_at' => now()->addDay(),
    ]);

    expect($share->isExpired())->toBeFalse();
});
