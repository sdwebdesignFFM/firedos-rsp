<?php

use App\Models\Folder;
use App\Rules\UniqueFolderOnSameLevelRule;

it('passes when folder does not exist on the same level', function () {
    $rootFolder = Folder::factory()->create([
        'name' => 'Root Folder',
        'parent_id' => null,
    ]);

    $folder = Folder::factory()->create([
        'name' => 'Existing Folder',
        'parent_id' => $rootFolder->id,
    ]);

    $rule = new UniqueFolderOnSameLevelRule($rootFolder->id);
    $failed = false;
    $function = function () use (&$failed) {
        $failed = true;
    };

    $rule->validate('name', 'New Folder', $function);

    expect($failed)->toBeFalse();
});

it('fails when folder exists on the same level', function () {
    $rootFolder = Folder::factory()->create([
        'name' => 'Root Folder',
        'parent_id' => null,
    ]);

    $existingFolder = Folder::factory()->create([
        'name' => 'Existing Folder',
        'parent_id' => $rootFolder->id,
    ]);

    $rule = new UniqueFolderOnSameLevelRule($rootFolder->id);
    $failed = false;
    $function = function () use (&$failed) {
        $failed = true;
    };

    $rule->validate('name', 'Existing Folder', $function);

    expect($failed)->toBeTrue();
});
