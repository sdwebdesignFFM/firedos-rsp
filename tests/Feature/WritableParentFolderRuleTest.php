<?php

use App\Models\Folder;
use App\Models\User;
use App\Rules\WritableParentFolderRule;

it('passes when user has writeable access to parent folder', function () {
    $user = User::factory()->create();
    $parentFolder = Folder::factory()->create([
        'owner_id' => $user->id,
    ]);

    $subFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $parentFolder->id,
    ]);

    $rule = new WritableParentFolderRule();
    $failed = false;
    $callback = function () use (&$failed) {
        $failed = true;
    };

    $this->actingAs($user);
    $rule->validate('parentId', $subFolder->id, $callback);

    expect($failed)->toBeFalse();
});

it('fails when user does not have writeable access to parent folder', function () {
    $user = User::factory()->create();
    $parentFolder = Folder::factory()->create([
        'owner_id' => $user->id,
    ]);

    $subFolder = Folder::factory()->create([
        'parent_id' => $parentFolder->id,
    ]);

    $rule = new WritableParentFolderRule();
    $failed = false;
    $callback = function () use (&$failed) {
        $failed = true;
    };

    $this->actingAs($user);
    $rule->validate('parentId', $subFolder->id, $callback);

    expect($failed)->toBeTrue();
});
