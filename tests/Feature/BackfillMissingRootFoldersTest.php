<?php

use App\Models\User;

it('backfills missing root and shared folders', function () {
    $user = User::factory()->create();

    // Simulate legacy user without root/shared folders
    $user->ownedFolders()->delete();
    expect($user->fresh()->ownedFolders)->toHaveCount(0);

    $user->ensureRootAndSharedFolders();

    // Root and Shared folder should be recreated
    expect($user->ownedFolders)->toHaveCount(2);
    expect($user->getRootFolder())->not->toBeNull();
    expect($user->getRootFolder()->name)->toBe($user->email);
    expect($user->getSharedFolder())->not->toBeNull();
    expect($user->getSharedFolder()->is_shared_root)->toBeTrue();
});
