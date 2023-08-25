<?php

use App\Models\Enums\SharePermissionType;
use App\Models\File;
use App\Models\Folder;
use App\Models\Share;
use App\Models\User;

it('belongs to a parent folder', function () {
    $folder = Folder::factory()->create();

    expect($folder->parent)->toBeInstanceOf(Folder::class);
});

it('has many folders', function () {
    $folder = Folder::factory()->hasChildren()->create();

    expect($folder->children)->toHaveCount(1);
    expect($folder->children->first())->toBeInstanceOf(Folder::class);
});

it('belongs to an owner', function () {
    $folder = Folder::factory()->create();

    expect($folder->owner)->toBeInstanceOf(User::class);
});

it('has many files', function () {
    $folder = Folder::factory()->hasFiles(4)->create();

    expect($folder->files)->toHaveCount(4);
    expect($folder->files->first())->toBeInstanceOf(File::class);
});

it('has many shares', function () {
    $folder = Folder::factory()->has(Share::factory(4))->create();
    expect($folder->shares)->toHaveCount(4);
    expect($folder->shares->first())->toBeInstanceOf(Share::class);
});

it('has a virtual path', function () {
    $user = User::factory()->create();

    $subFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $subSubFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $subFolder->id,
    ]);

    $this->actingAs($user);
    expect($subSubFolder->virtual_path)->toEqual("{$user->getRootFolder()->slug}/{$subFolder->slug}/{$subSubFolder->slug}");
});

it('has a virtual path with no rootFolder access', function () {
    $user = User::factory()->create();
    $rootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);

    $subFolder = Folder::factory()->create([
        'parent_id' => $rootFolder->id,
    ]);
    $subFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $subSubFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $subFolder->id,
    ]);

    $this->actingAs($user);
    expect($subSubFolder->virtual_path)->toEqual("{$subFolder->slug}/{$subSubFolder->slug}");
});

it('has a virtual path with rootFolder and subSubFolder access but no access to the folder in between', function () {
    $user = User::factory()->create();


    $someonesSubFolder = Folder::factory()->create();

    $subSubFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $someonesSubFolder->id,
    ]);
    $subSubFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $this->actingAs($user);
    expect($subSubFolder->virtual_path)->toEqual("{$subSubFolder->slug}");
});

it('creates a slug when creating or updating', function () {
    $folder = Folder::factory()->create([
        'name' => 'My Folder',
    ]);

    expect($folder->slug)->toEqual('my-folder');

    $folder->update([
        'name' => 'My Folder 2',
    ]);

    expect($folder->slug)->toEqual('my-folder-2');
});
