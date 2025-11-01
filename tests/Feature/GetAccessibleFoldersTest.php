<?php

use App\Actions\GetAccessibleFolders;
use App\Models\Enums\SharePermissionType;
use App\Models\File;
use App\Models\Folder;
use App\Models\Group;
use App\Models\User;

it('returns the owners subFolders from the root folder', function () {
    $user = createStaff();
    $subFolders = Folder::factory(3)->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $unrelatedFolders = Folder::factory(3)->create([
        'parent_id' => null,
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user);

    expect($accessibleFolders->pluck('id'))->toEqual(collect([
        $user->getSharedFolder()->id,
        ...$subFolders->pluck('id'),
    ]));
});

it('returns a folder for a explicit assigned user', function () {
    $user = createStaff();

    $folder = Folder::factory()->create();
    $folder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $unrelatedFolder = Folder::factory()->create();

    // Assigned Files should not be returned
    $assignedFile = File::factory()->create([
        'folder_id' => null,
    ]);
    $assignedFile->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user, $user->getSharedFolder());

    expect($accessibleFolders->count())->toEqual(1);

    expect($accessibleFolders->pluck('id'))->toContain(
        $folder->id,
    );
    expect($accessibleFolders->doesntContain($assignedFile->folder))->toBeTrue();
});

it('returns a folder for a implicit assigned user through a group', function () {
    $user = createStaff();
    $folder = Folder::factory()->create();

    $unrelatedFolder = Folder::factory()->create();

    $group = Group::factory()->hasAttached($user)->create();
    $folder->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ,
    ]);

    $assignedFile = File::factory()->create([
        'folder_id' => null,
    ]);
    $assignedFile->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ,
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user, $user->getSharedFolder());

    expect($accessibleFolders->count())->toEqual(1);
    expect($accessibleFolders->pluck('id'))->toContain(
        $folder->id,
    );
    expect($accessibleFolders->doesntContain($assignedFile->folder))->toBeTrue();
});

it('returns folders for a all types of assignments', function () {
    $user = createStaff();

    // Explicitly assigned folder
    $assignedFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);
    $assignedFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    // Implicitly assigned root folder
    $groupAssignedFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);
    $group = Group::factory()->hasAttached($user)->create();
    $groupAssignedFolder->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ,
    ]);

    $unrelatedFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user, $user->getSharedFolder());

    expect($accessibleFolders->pluck('id'))->toContain(
        $assignedFolder->id,
        $groupAssignedFolder->id,
    );
});

it('should return the accessible subfolder at root level', function () {
    $user = createStaff();

    $unrelatedFolder = Folder::factory()->create();
    $unrelatedSubFoldersFromUnrelatedFolder = Folder::factory(4)->create([
        'parent_id' => $unrelatedFolder->id,
    ]);

    $assignedSubFolderFromUnrelatedFolder = Folder::factory()->create([
        'parent_id' => $unrelatedFolder->id,
    ]);
    $assignedSubFolderFromUnrelatedFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user);

    expect($accessibleFolders->pluck('id'))->toContain(
        $user->getSharedFolder()->id,
    );

    $accessibleFoldersOnSharedFolder = GetAccessibleFolders::run(
        user: $user,
        folder: $user->getSharedFolder()
    );
    expect($accessibleFoldersOnSharedFolder->pluck('id'))->toContain(
        $assignedSubFolderFromUnrelatedFolder->id,
    );
});

it('should return all accessible folders for a given rootFolder', function () {
    $user = createStaff();

    $ownSubFolders = Folder::factory(4)->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $unrelatedFolder = Folder::factory()->create();
    $unrelatedSubFoldersFromUnrelatedFolder = Folder::factory(4)->create([
        'parent_id' => $unrelatedFolder->id,
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user, $user->getRootFolder());

    expect($accessibleFolders->pluck('id'))->toEqual(collect([
        $ownSubFolders->pluck('id'),
    ])->flatten());
});

it('should return all accessible folders for a given subFolder', function () {
    $user = User::factory()->create();

    $unrelatedFolder = Folder::factory()->create();

    $unrelatedSubFoldersFromUnrelatedFolder = Folder::factory(4)->create([
        'parent_id' => $unrelatedFolder->id,
    ]);

    $assignedSubFolderFromUnrelatedFolder = Folder::factory()->create([
        'parent_id' => $unrelatedFolder->id,
    ]);

    $assignedSubFolderFromUnrelatedFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user, $assignedSubFolderFromUnrelatedFolder);
    expect($accessibleFolders->pluck('id'))->toBeEmpty();

    $assignedSubSubFolder = Folder::factory()->create([
        'parent_id' => $assignedSubFolderFromUnrelatedFolder->id,
    ]);
    $assignedSubSubFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user, $assignedSubFolderFromUnrelatedFolder);

    expect($accessibleFolders->pluck('id'))->toEqual(collect([
        $assignedSubSubFolder->id,
    ]));
});

// Performance optimization tests: Verify folder permissions are appended

it('returns folders with can_write_by_user permission attribute', function () {
    $user = createStaff();
    $folder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $this->actingAs($user);
    $accessibleFolders = GetAccessibleFolders::run($user);

    $createdFolder = $accessibleFolders->firstWhere('id', $folder->id);
    expect($createdFolder)->not->toBeNull();
    expect($createdFolder->can_write_by_user)->toBeTrue();
});

it('returns folders with can_delete_by_user permission attribute', function () {
    $user = createStaff();
    $folder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $this->actingAs($user);
    $accessibleFolders = GetAccessibleFolders::run($user);

    $createdFolder = $accessibleFolders->firstWhere('id', $folder->id);
    expect($createdFolder)->not->toBeNull();
    expect($createdFolder->can_delete_by_user)->toBeTrue();
});

it('returns shared folders with correct write permissions', function () {
    $owner = createStaff();
    $user = createStaff();

    $folder = Folder::factory()->create([
        'owner_id' => $owner->id,
        'parent_id' => $owner->getRootFolder()->id,
    ]);

    $folder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::WRITE,
    ]);

    $this->actingAs($user);
    $accessibleFolders = GetAccessibleFolders::run($user, $user->getSharedFolder());

    expect($accessibleFolders)->toHaveCount(1);
    expect($accessibleFolders->first()->can_write_by_user)->toBeTrue();
    expect($accessibleFolders->first()->can_delete_by_user)->toBeFalse();
});

it('returns shared folders with correct read-only permissions', function () {
    $owner = createStaff();
    $user = createStaff();

    $folder = Folder::factory()->create([
        'owner_id' => $owner->id,
        'parent_id' => $owner->getRootFolder()->id,
    ]);

    $folder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $this->actingAs($user);
    $accessibleFolders = GetAccessibleFolders::run($user, $user->getSharedFolder());

    expect($accessibleFolders)->toHaveCount(1);
    expect($accessibleFolders->first()->can_write_by_user)->toBeFalse();
    expect($accessibleFolders->first()->can_delete_by_user)->toBeFalse();
});

it('returns folders with share relationships eagerly loaded', function () {
    $user = createStaff();
    $otherUser = createStaff();

    $folder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $folder->shares()->create([
        'shared_with_id' => $otherUser->id,
        'permission' => SharePermissionType::READ,
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user);

    $createdFolder = $accessibleFolders->firstWhere('id', $folder->id);
    expect($createdFolder)->not->toBeNull();
    expect($createdFolder->relationLoaded('shares'))->toBeTrue();
    expect($createdFolder->shares)->toHaveCount(1);
    expect($createdFolder->shares->first()->relationLoaded('sharedWithUser'))->toBeTrue();
});

it('returns folders with owner relationship eagerly loaded', function () {
    $user = createStaff();

    $folder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $accessibleFolders = GetAccessibleFolders::run($user);

    $createdFolder = $accessibleFolders->firstWhere('id', $folder->id);
    expect($createdFolder)->not->toBeNull();
    expect($createdFolder->relationLoaded('owner'))->toBeTrue();
    expect($createdFolder->owner->id)->toBe($user->id);
});
