<?php

use App\Actions\GetAccessibleFolders;
use App\Models\Enums\SharePermissionType;
use App\Models\File;
use App\Models\Folder;
use App\Models\Group;
use App\Models\Share;
use App\Models\User;

it('returns no folders if there is no assignment', function () {
    $user = User::factory()->create();
    $rootFolders = Folder::factory()->count(3)->create([
        'parent_id' => null,
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user);

    expect($accessibleFolders)->toBeEmpty();
});

it('returns the owners root folders', function () {
    $user = User::factory()->create();
    $rootFolders = Folder::factory()->count(3)->create([
        'parent_id' => null,
        'owner_id' => $user->id,
    ]);
    $unrelatedFolders = Folder::factory(3)->create([
        'parent_id' => null,
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user);

    expect($accessibleFolders->pluck('id'))->toEqual($rootFolders->pluck('id'));
});

it('returns root folders for a explicit assigned user', function () {
    $user = User::factory()->create();
    $rootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);
    $rootFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ
    ]);
    $unrelatedFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);

    // Assigned Files should not be returned
    $assignedFile = File::factory()->create([
        'folder_id' => null
    ]);
    $assignedFile->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user);

    expect($accessibleFolders->pluck('id'))->toEqual(collect([$rootFolder->id]));
    expect($accessibleFolders->count())->toEqual(1);
    expect($accessibleFolders->doesntContain($assignedFile->folder))->toBeTrue();
});

it('returns root folders for a implicit assigned user through a group', function () {
    $user = User::factory()->create();
    $rootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);
    $unrelatedFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);

    $group = Group::factory()->hasAttached($user)->create();
    $rootFolder->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ
    ]);

    $assignedFile = File::factory()->create([
        'folder_id' => null
    ]);
    $assignedFile->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user);

    expect($accessibleFolders->pluck('id'))->toEqual(collect([$rootFolder->id]));
    expect($accessibleFolders->count())->toEqual(1);
    expect($accessibleFolders->doesntContain($assignedFile->folder))->toBeTrue();
});

it('returns root folders for a all types of assignments', function () {
    $user = User::factory()->create();
    // Own root folder
    $ownRootFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => null,
    ]);

    // Explicitly assigned root folder
    $assignedRootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);
    $assignedRootFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ
    ]);

    // Implicitly assigned root folder
    $groupAssignedRootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);
    $group = Group::factory()->hasAttached($user)->create();
    $groupAssignedRootFolder->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ
    ]);

    $unrelatedFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user);

    expect($accessibleFolders->pluck('id'))->toEqual(collect([
        $ownRootFolder->id,
        $assignedRootFolder->id,
        $groupAssignedRootFolder->id,
    ]));
});

it('should return the accessible subfolder at root level', function () {
    $user = User::factory()->create();
    $ownRootFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => null,
    ]);

    $unrelatedRootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);
    $unrelatedSubFoldersFromUnrelatedRootFolder = Folder::factory(4)->create([
        'parent_id' => $unrelatedRootFolder->id,
    ]);

    $assignedSubFolderFromUnrelatedRootFolder = Folder::factory()->create([
        'parent_id' => $unrelatedRootFolder->id,
    ]);
    $assignedSubFolderFromUnrelatedRootFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user);

    expect($accessibleFolders->pluck('id'))->toEqual(collect([
        $ownRootFolder->id,
        $assignedSubFolderFromUnrelatedRootFolder->id,
    ]));
});

it('should return all accessible folders for a given rootFolder', function () {
    $user = User::factory()->create();
    $ownRootFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => null,
    ]);
    $ownSubFolders = Folder::factory(4)->create([
        'owner_id' => $user->id,
        'parent_id' => $ownRootFolder->id,
    ]);

    $unrelatedRootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);
    $unrelatedSubFoldersFromUnrelatedRootFolder = Folder::factory(4)->create([
        'parent_id' => $unrelatedRootFolder->id,
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user, $ownRootFolder);

    expect($accessibleFolders->pluck('id'))->toEqual(collect([
        $ownSubFolders->pluck('id'),
    ])->flatten());
});

it('should return all accessible folders for a given subFolder', function () {
    $user = User::factory()->create();
    $unrelatedRootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);
    $unrelatedSubFoldersFromUnrelatedRootFolder = Folder::factory(4)->create([
        'parent_id' => $unrelatedRootFolder->id,
    ]);

    $assignedSubFolderFromUnrelatedRootFolder = Folder::factory()->create([
        'parent_id' => $unrelatedRootFolder->id,
    ]);

    $assignedSubFolderFromUnrelatedRootFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user, $assignedSubFolderFromUnrelatedRootFolder);
    expect($accessibleFolders->pluck('id'))->toBeEmpty();

    $assignedSubSubFolder = Folder::factory()->create([
        'parent_id' => $assignedSubFolderFromUnrelatedRootFolder->id,
    ]);
    $assignedSubSubFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user, $assignedSubFolderFromUnrelatedRootFolder);

    expect($accessibleFolders->pluck('id'))->toEqual(collect([
        $assignedSubSubFolder->id,
    ]));
});
