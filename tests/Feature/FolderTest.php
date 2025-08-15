<?php

use App\Models\Enums\SharePermissionType;
use App\Models\File;
use App\Models\Folder;
use App\Models\OneDriveSync;
use App\Models\Share;
use App\Models\User;

use function Pest\Laravel\actingAs;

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

it('has one oneDriveSync', function () {
    $folder = Folder::factory()->hasOneDriveSync()->create();

    expect($folder->oneDriveSync)->toBeInstanceOf(OneDriveSync::class);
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

it('has breadcrumbs', function () {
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

    expect($subSubFolder->breadcrumbs)
        ->toBeArray()
        ->toHaveCount(2)
        ->toEqual([
            [
                'id' => $subFolder->id,
                'name' => $subFolder->name,
                'slug' => $subFolder->slug,
            ],
            [
                'id' => $subSubFolder->id,
                'name' => $subSubFolder->name,
                'slug' => $subSubFolder->slug,
            ],
        ]);
});

it('has breadcrumbs with no rootFolder access', function () {
    $user = createPartner();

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

    actingAs($user);

    expect($subSubFolder->breadcrumbs)
        ->toBeArray()
        ->toHaveCount(3)
        ->toEqual([
            [
                'id' => $user->getSharedFolder()->id,
                'name' => $user->getSharedFolder()->name,
                'slug' => $user->getSharedFolder()->slug,
            ],
            [
                'id' => $subFolder->id,
                'name' => $subFolder->name,
                'slug' => $subFolder->slug,
            ],
            [
                'id' => $subSubFolder->id,
                'name' => $subSubFolder->name,
                'slug' => $subSubFolder->slug,
            ],
        ]);
});

it('has breadcrumbs with rootFolder and subSubFolder access but no access to the folder in between', function () {
    $user = createPartner();

    $someonesSubFolder = Folder::factory()->create();

    $subSubFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $someonesSubFolder->id,
    ]);
    $subSubFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    actingAs($user);

    expect($subSubFolder->breadcrumbs)
        ->toBeArray()
        ->toHaveCount(2)
        ->toEqual([
            [
                'id' => $user->getSharedFolder()->id,
                'name' => $user->getSharedFolder()->name,
                'slug' => $user->getSharedFolder()->slug,
            ],
            [
                'id' => $subSubFolder->id,
                'name' => $subSubFolder->name,
                'slug' => $subSubFolder->slug,
            ],
        ]);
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
