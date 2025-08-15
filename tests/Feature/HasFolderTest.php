<?php

use App\Models\Enums\SharePermissionType;
use App\Models\Folder;
use App\Models\Group;
use App\Models\User;

it('should create a root folder for every new user', function () {
    $user = createStaff();

    // Root and Shared folder
    expect($user->ownedFolders)->toHaveCount(2);
    expect($user->ownedFolders->first()->name)->toEqual($user->email);
    expect($user->ownedFolders->last()->name)->toEqual('Shared');
});

it('should not create another root folder for an existing user', function () {
    // expect error
    $user = User::factory()->create();
    $user->ownedFolders()->create([
        'name' => 'Test',
        'parent_id' => null,
    ]);
})->throws(Exception::class);

it('should return the root folder', function () {
    $user = User::factory()->create();

    expect($user->getRootFolder()->name)->toBe($user->email);
});

it('has many owned folders', function () {
    $user = createStaff();

    // Root and Shared folder
    expect($user->ownedFolders)->toHaveCount(2);
    expect($user->ownedFolders->first())->toBeInstanceOf(Folder::class);
});

it('can check folder access', function () {
    $user = User::factory()->create();
    $unrelatedFolder = Folder::factory()->create();

    $directlyAssignedFolder = Folder::factory()->create();
    $directlyAssignedFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $indirectlyAssignedFolder = Folder::factory()->create();
    $group = Group::factory()->hasAttached($user)->create();
    $indirectlyAssignedFolder->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ,
    ]);

    expect($user->canAccessFolder($user->getRootFolder()))->toBeTrue();
    expect($user->canAccessFolder($unrelatedFolder))->toBeFalse();
    expect($user->canAccessFolder($directlyAssignedFolder))->toBeTrue();
    expect($user->canAccessFolder($indirectlyAssignedFolder))->toBeTrue();
});

it('can check folder write permission', function () {
    $user = User::factory()->create();
    $unrelatedFolder = Folder::factory()->create();

    $directlyAssignedFolderWithReadPermission = Folder::factory()->create();
    $directlyAssignedFolderWithReadPermission->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $directlyAssignedFolderWithWritePermission = Folder::factory()->create();
    $directlyAssignedFolderWithWritePermission->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::WRITE,
    ]);

    $indirectlyAssignedFolderWithReadPermission = Folder::factory()->create();
    $group = Group::factory()->hasAttached($user)->create();
    $indirectlyAssignedFolderWithReadPermission->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ,
    ]);

    $indirectlyAssignedFolderWithWritePermission = Folder::factory()->create();
    $group = Group::factory()->hasAttached($user)->create();
    $indirectlyAssignedFolderWithWritePermission->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::WRITE,
    ]);

    expect($user->canWriteFolder($user->getRootFolder()))->toBeTrue();
    expect($user->canWriteFolder($unrelatedFolder))->toBeFalse();
    expect($user->canWriteFolder($directlyAssignedFolderWithReadPermission))->toBeFalse();
    expect($user->canWriteFolder($directlyAssignedFolderWithWritePermission))->toBeTrue();
    expect($user->canWriteFolder($indirectlyAssignedFolderWithReadPermission))->toBeFalse();
    expect($user->canWriteFolder($indirectlyAssignedFolderWithWritePermission))->toBeTrue();
});

it('can check folder delete permission', function () {
    $user = User::factory()->create();

    $unrelatedFolder = Folder::factory()->create();

    $directlyAssignedFolderWithReadPermission = Folder::factory()->create();
    $directlyAssignedFolderWithReadPermission->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $directlyAssignedFolderWithDeletePermission = Folder::factory()->create();
    $directlyAssignedFolderWithDeletePermission->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::DELETE,
    ]);

    $indirectlyAssignedFolderWithReadPermission = Folder::factory()->create();
    $group = Group::factory()->hasAttached($user)->create();
    $indirectlyAssignedFolderWithReadPermission->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ,
    ]);

    $indirectlyAssignedFolderWithDeletePermission = Folder::factory()->create();
    $group = Group::factory()->hasAttached($user)->create();
    $indirectlyAssignedFolderWithDeletePermission->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::DELETE,
    ]);

    expect($user->canDeleteFolder($user->getRootFolder()))->toBeTrue();
    expect($user->canDeleteFolder($unrelatedFolder))->toBeFalse();
    expect($user->canDeleteFolder($directlyAssignedFolderWithReadPermission))->toBeFalse();
    expect($user->canDeleteFolder($directlyAssignedFolderWithDeletePermission))->toBeTrue();
    expect($user->canDeleteFolder($indirectlyAssignedFolderWithReadPermission))->toBeFalse();
    expect($user->canDeleteFolder($indirectlyAssignedFolderWithDeletePermission))->toBeTrue();
});
