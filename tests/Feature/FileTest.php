<?php

use App\Models\File;
use App\Models\Folder;
use App\Models\Group;
use App\Models\Share;
use App\Models\User;

it('belongs to a folder', function () {
    $file = File::factory()->forFolder()->create();

    expect($file->folder)->toBeInstanceOf(Folder::class);
});

it('belongs to an owner', function () {
    $file = File::factory()->forOwner()->create();

    expect($file->owner)->toBeInstanceOf(User::class);
});

it('has many shares', function () {
    $file = File::factory()->hasShares(4)->create();

    expect($file->shares)->toHaveCount(4);
    expect($file->shares->first())->toBeInstanceOf(Share::class);
});
