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

it('passes when renaming folder with case-only change (AB#604)', function () {
    $rootFolder = Folder::factory()->create([
        'name' => 'Root Folder',
        'parent_id' => null,
    ]);

    $existingFolder = Folder::factory()->create([
        'name' => 'sales exchange',
        'parent_id' => $rootFolder->id,
    ]);

    // Renaming "sales exchange" to "Sales exchange"
    $rule = new UniqueFolderOnSameLevelRule($rootFolder->id, $existingFolder);
    $failed = false;
    $function = function () use (&$failed) {
        $failed = true;
    };

    $rule->validate('name', 'Sales exchange', $function);

    expect($failed)->toBeFalse();
});

it('passes when renaming folder to completely different name', function () {
    $rootFolder = Folder::factory()->create([
        'name' => 'Root Folder',
        'parent_id' => null,
    ]);

    $existingFolder = Folder::factory()->create([
        'name' => 'Old Name',
        'parent_id' => $rootFolder->id,
    ]);

    $rule = new UniqueFolderOnSameLevelRule($rootFolder->id, $existingFolder);
    $failed = false;
    $function = function () use (&$failed) {
        $failed = true;
    };

    $rule->validate('name', 'New Name', $function);

    expect($failed)->toBeFalse();
});

it('fails when renaming to a name that belongs to another folder', function () {
    $rootFolder = Folder::factory()->create([
        'name' => 'Root Folder',
        'parent_id' => null,
    ]);

    $folder1 = Folder::factory()->create([
        'name' => 'Folder One',
        'parent_id' => $rootFolder->id,
    ]);

    $folder2 = Folder::factory()->create([
        'name' => 'Folder Two',
        'parent_id' => $rootFolder->id,
    ]);

    // Try to rename folder2 to folder1's name
    $rule = new UniqueFolderOnSameLevelRule($rootFolder->id, $folder2);
    $failed = false;
    $function = function () use (&$failed) {
        $failed = true;
    };

    $rule->validate('name', 'Folder One', $function);

    expect($failed)->toBeTrue();
});

it('fails when renaming with case-only change to another folders name', function () {
    $rootFolder = Folder::factory()->create([
        'name' => 'Root Folder',
        'parent_id' => null,
    ]);

    $folder1 = Folder::factory()->create([
        'name' => 'marketing',
        'parent_id' => $rootFolder->id,
    ]);

    $folder2 = Folder::factory()->create([
        'name' => 'sales',
        'parent_id' => $rootFolder->id,
    ]);

    // Try to rename folder2 to "Marketing" (case-only change of folder1's name)
    $rule = new UniqueFolderOnSameLevelRule($rootFolder->id, $folder2);
    $failed = false;
    $function = function () use (&$failed) {
        $failed = true;
    };

    $rule->validate('name', 'Marketing', $function);

    expect($failed)->toBeTrue();
});
