<?php

use App\Models\File;
use App\Models\Folder;
use App\Models\User;

it('has belongs to a parent folder', function () {
    $folder = Folder::factory()->forParent()->create();

    expect($folder->parent)->toBeInstanceOf(Folder::class);
});

it('has has many folders', function () {
    $folder = Folder::factory()->hasChildren()->create();

    expect($folder->children)->toHaveCount(1);
    expect($folder->children->first())->toBeInstanceOf(Folder::class);
});

it('has belongs to an owner', function () {
    $folder = Folder::factory()->forOwner()->create();

    expect($folder->owner)->toBeInstanceOf(User::class);
});

it('has many files', function () {
    $folder = Folder::factory()->hasFiles(4)->create();

    expect($folder->files)->toHaveCount(4);
    expect($folder->files->first())->toBeInstanceOf(File::class);
});
