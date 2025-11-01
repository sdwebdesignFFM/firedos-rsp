<?php

use App\Actions\GetAccessibleFiles;
use App\Actions\GetAccessibleFolders;
use App\Models\Enums\SharePermissionType;
use App\Models\File;
use App\Models\Folder;
use App\Models\Group;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

it('returns no files if there is no assignment', function () {
    $user = User::factory()->create();
    $file = File::factory(3)->create([
        'folder_id' => null,
    ]);

    $accessibleFiles = GetAccessibleFiles::run($user);

    expect($accessibleFiles)->toBeEmpty();
});

it('returns the owners root files', function () {
    $user = User::factory()->create();
    $files = File::factory(3)->create([
        'folder_id' => $user->getRootFolder()->id,
        'owner_id' => $user->id,
    ]);

    $unrelatedFiles = File::factory(3)->create([
        'folder_id' => null,
    ]);

    $accessibleFiles = GetAccessibleFiles::run($user);

    expect($accessibleFiles->pluck('id'))->toEqual($files->pluck('id'));
});

it('returns root files for a explicit assigned user', function () {
    $user = createStaff();
    $sharedFile = File::factory()->create([
        'folder_id' => null,
    ]);
    $sharedFile->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);
    $unrelatedFile = File::factory()->create([
        'folder_id' => null,
    ]);

    // Assigned Folder should not be returned
    $assignedFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);
    $assignedFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $accessibleFiles = GetAccessibleFiles::run($user);

    expect($accessibleFiles->pluck('id'))->toEqual(collect([]));
    expect($accessibleFiles->count())->toEqual(0);
    expect($accessibleFiles->doesntContain($assignedFolder->folder))->toBeTrue();

    $accessibleFilesOnSharedFolder = GetAccessibleFiles::run(
        user: $user,
        folder: $user->getSharedFolder()
    );
    expect($accessibleFilesOnSharedFolder->pluck('id'))->toEqual(collect([
        $sharedFile->id,
    ]));
});

it('returns root files for a implicit assigned user through a group', function () {
    $user = createStaff();
    $sharedFile = File::factory()->create([
        'folder_id' => null,
    ]);
    $unrelatedFile = File::factory()->create([
        'folder_id' => null,
    ]);

    $group = Group::factory()->hasAttached($user)->create();
    $sharedFile->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ,
    ]);

    $assignedFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);
    $assignedFolder->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ,
    ]);

    $accessibleFiles = GetAccessibleFiles::run($user);

    expect($accessibleFiles->pluck('id'))->toEqual(collect([]));
    expect($accessibleFiles->count())->toEqual(0);
    expect($accessibleFiles->doesntContain($assignedFolder->folder))->toBeTrue();

    $accessibleFilesOnSharedFolder = GetAccessibleFiles::run(
        user: $user,
        folder: $user->getSharedFolder()
    );
    expect($accessibleFilesOnSharedFolder->pluck('id'))->toEqual(collect([
        $sharedFile->id,
    ]));
});

it('returns root files for a all types of assignments', function () {
    $user = createStaff();
    // Own root file
    $ownRootFile = File::factory()->create([
        'owner_id' => $user->id,
        'folder_id' => $user->getRootFolder()->id,
    ]);

    // Explicitly assigned root file
    $assignedRootFile = File::factory()->create([
        'folder_id' => null,
    ]);
    $assignedRootFile->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    // Implicitly assigned root file
    $groupAssignedRootFile = File::factory()->create([
        'folder_id' => null,
    ]);
    $group = Group::factory()->hasAttached($user)->create();
    $groupAssignedRootFile->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ,
    ]);

    $unrelatedFile = File::factory()->create([
        'folder_id' => null,
    ]);

    $accessibleFiles = GetAccessibleFiles::run($user);

    expect($accessibleFiles->pluck('id'))->toEqual(collect([
        $ownRootFile->id,
    ]));

    $accessibleFilesOnSharedFolder = GetAccessibleFiles::run(
        user: $user,
        folder: $user->getSharedFolder()
    );

    expect($accessibleFilesOnSharedFolder->pluck('id'))->toEqual(collect([
        $assignedRootFile->id,
        $groupAssignedRootFile->id,
    ]));
});

it('lists assigned files from inaccessible subfolders at shared root level', function () {
    $user = createStaff();
    $ownRootFile = File::factory()->create([
        'owner_id' => $user->id,
        'folder_id' => $user->getRootFolder()->id,
    ]);

    $unrelatedRootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);
    $unrelatedFileFromUnrelatedRootFolder = File::factory()->create([
        'folder_id' => $unrelatedRootFolder->id,
    ]);

    $assignedFileFromUnrelatedRootFolder = File::factory()->create([
        'folder_id' => $unrelatedRootFolder->id,
    ]);
    $assignedFileFromUnrelatedRootFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $accessibleFiles = GetAccessibleFiles::run($user);

    expect($accessibleFiles->pluck('id'))->toEqual(collect([
        $ownRootFile->id,
    ]));

    $accessibleFilesOnSharedFolder = GetAccessibleFiles::run(
        user: $user,
        folder: $user->getSharedFolder()
    );
    expect($accessibleFilesOnSharedFolder->pluck('id'))->toEqual(collect([
        $assignedFileFromUnrelatedRootFolder->id,
    ]));
});

it('should return all accessible files for a given rootFolder', function () {
    $user = User::factory()->create();

    $ownFilesFromRootFolder = File::factory(4)->create([
        'owner_id' => $user->id,
        'folder_id' => $user->getRootFolder()->id,
    ]);

    $unrelatedRootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);
    $unrelatedSubFoldersFromUnrelatedRootFolder = File::factory(4)->create([
        'folder_id' => $unrelatedRootFolder->id,
    ]);

    $accessibleFiles = GetAccessibleFiles::run(user: $user, folder: $user->getRootFolder());

    expect($accessibleFiles->pluck('id'))->toEqual(collect([
        $ownFilesFromRootFolder->pluck('id'),
    ])->flatten());
});

it('should return all accessible files for a given subFolder', function () {
    $user = User::factory()->create();
    $inaccessibleRootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);

    $assignedSubFolderFromUnrelatedRootFolder = Folder::factory()->create([
        'parent_id' => $inaccessibleRootFolder->id,
    ]);
    $assignedSubFolderFromUnrelatedRootFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $assignedSubFolderFile = File::factory()->create([
        'folder_id' => $assignedSubFolderFromUnrelatedRootFolder->id,
    ]);
    $assignedSubFolderFile->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $indirectlyAssignedSubFolderFile = File::factory()->create([
        'folder_id' => $assignedSubFolderFromUnrelatedRootFolder->id,
    ]);
    $group = Group::factory()->hasAttached($user)->create();
    $indirectlyAssignedSubFolderFile->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ,
    ]);

    $accessibleFiles = GetAccessibleFiles::run(
        user: $user,
        folder: $assignedSubFolderFromUnrelatedRootFolder
    );
    expect($accessibleFiles->pluck('id'))->toEqual(collect([
        $assignedSubFolderFile->id,
        $indirectlyAssignedSubFolderFile->id,
    ]));
});

it('should not return a file at from a subSubfolder in the root folder', function () {
    $user = User::factory()->create();

    $subFolder = Folder::factory()->create([
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $deeplyNestedFolder = Folder::factory()->create([
        'parent_id' => $subFolder->id,
    ]);

    $file = File::factory()->create([
        'owner_id' => $user->id,
        'folder_id' => $deeplyNestedFolder->id,
    ]);

    $accessibleFilesInSubfolder = GetAccessibleFiles::run(
        user: $user,
        folder: $deeplyNestedFolder
    );
    expect($accessibleFilesInSubfolder->pluck('id'))->toEqual(collect([
        $file->id,
    ]));

    $accessibleFilesInRootFolder = GetAccessibleFiles::run($user);
    expect($accessibleFilesInRootFolder->pluck('id'))->toEqual(collect([]));
});

it('returns independently shared files but not files in shared folder', function () {
    $owner = createStaff();
    $userToShareWith = createStaff();

    // Create a folder and a subfolder and share it with the user
    $folder = Folder::factory()->create([
        'parent_id' => $owner->getRootFolder()->id,
        'owner_id' => $owner->id,
    ]);

    $sharedSubFolder = Folder::factory()->create([
        'parent_id' => $folder->id,
        'owner_id' => $owner->id,
    ]);
    $sharedSubFolder->shares()->create([
        'shared_with_id' => $userToShareWith->id,
        'permission' => SharePermissionType::READ,
    ]);

    // Create a file within the shared subfolder (which is automatically shared with the user)
    $fileInSharedSubFolder = File::factory()->create([
        'folder_id' => $sharedSubFolder->id,
        'owner_id' => $owner->id,
    ]);
    expect($userToShareWith->directlyAssignedShares()->count())->toEqual(2);

    // Create an independently shared file in another subfolder
    $anotherFolder = Folder::factory()->create([
        'parent_id' => $owner->getRootFolder()->id,
        'owner_id' => $owner->id,
    ]);
    $anotherSubFolder = Folder::factory()->create([
        'parent_id' => $anotherFolder->id,
        'owner_id' => $owner->id,
    ]);
    $independentlySharedFile = File::factory()->create([
        'folder_id' => $anotherSubFolder->id,
        'owner_id' => $owner->id,
    ]);
    $independentlySharedFile->shares()->create([
        'shared_with_id' => $userToShareWith->id,
        'permission' => SharePermissionType::READ,
    ]);

    expect($userToShareWith->directlyAssignedShares()->count())->toEqual(3);

    // for Root Folder no files should be returned
    $accessibleFolders = GetAccessibleFolders::run($userToShareWith);
    $accessibleFiles = GetAccessibleFiles::run($userToShareWith, $accessibleFolders);
    expect($accessibleFiles->pluck('id'))->toEqual(collect([]));

    // for Shared Root Folder only the independently shared file should be returned
    $accessibleFolders = GetAccessibleFolders::run(
        user: $userToShareWith,
        folder: $userToShareWith->getSharedFolder()
    );
    $accessibleFiles = GetAccessibleFiles::run(
        user: $userToShareWith,
        accessibleFolders: $accessibleFolders,
        folder: $userToShareWith->getSharedFolder()
    );
    expect($accessibleFiles->pluck('id'))->toEqual(collect([
        $independentlySharedFile->id,
    ]));

    // for the shared subfolder only the file in the subfolder should be returned
    $accessibleFolders = GetAccessibleFolders::run($userToShareWith, $sharedSubFolder);
    $accessibleFiles = GetAccessibleFiles::run($userToShareWith, $accessibleFolders, $sharedSubFolder);

    expect($accessibleFiles->pluck('id'))->toEqual(collect([
        $fileInSharedSubFolder->id,
    ]));
});

// Performance optimization tests: Verify file attributes are appended

it('returns files with signed_url attribute appended', function () {
    Storage::fake('do');

    $user = User::factory()->create();
    $file = File::factory()->create([
        'owner_id' => $user->id,
        'folder_id' => $user->getRootFolder()->id,
    ]);

    Storage::disk('do')->put($file->path, 'test content');

    $accessibleFiles = GetAccessibleFiles::run($user);

    expect($accessibleFiles)->toHaveCount(1);
    expect($accessibleFiles->first()->signed_url)->not->toBeNull();
});

it('returns files with thumbnail_url attribute appended', function () {
    Storage::fake('do');
    $user = User::factory()->create();
    $file = File::factory()->create([
        'owner_id' => $user->id,
        'folder_id' => $user->getRootFolder()->id,
        'thumbnail_path' => 'thumbnails/test.jpg', // Ensure file has a thumbnail
    ]);

    $accessibleFiles = GetAccessibleFiles::run($user);

    expect($accessibleFiles)->toHaveCount(1);
    expect($accessibleFiles->first())->toHaveKey('thumbnail_url');
});

it('returns files with can_write_by_user permission attribute', function () {
    $user = User::factory()->create();
    $file = File::factory()->create([
        'owner_id' => $user->id,
        'folder_id' => $user->getRootFolder()->id,
    ]);

    $this->actingAs($user);
    $accessibleFiles = GetAccessibleFiles::run($user);

    expect($accessibleFiles)->toHaveCount(1);
    expect($accessibleFiles->first()->can_write_by_user)->toBeTrue();
});

it('returns files with can_delete_by_user permission attribute', function () {
    $user = User::factory()->create();
    $file = File::factory()->create([
        'owner_id' => $user->id,
        'folder_id' => $user->getRootFolder()->id,
    ]);

    $this->actingAs($user);
    $accessibleFiles = GetAccessibleFiles::run($user);

    expect($accessibleFiles)->toHaveCount(1);
    expect($accessibleFiles->first()->can_delete_by_user)->toBeTrue();
});

it('returns files with share relationships eagerly loaded', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $file = File::factory()->create([
        'owner_id' => $user->id,
        'folder_id' => $user->getRootFolder()->id,
    ]);

    $file->shares()->create([
        'shared_with_id' => $otherUser->id,
        'permission' => SharePermissionType::READ,
    ]);

    $accessibleFiles = GetAccessibleFiles::run($user);

    expect($accessibleFiles)->toHaveCount(1);
    expect($accessibleFiles->first()->relationLoaded('shares'))->toBeTrue();
    expect($accessibleFiles->first()->shares)->toHaveCount(1);
    expect($accessibleFiles->first()->shares->first()->relationLoaded('sharedWithUser'))->toBeTrue();
});

it('returns files with owner relationship eagerly loaded', function () {
    $user = User::factory()->create();
    $file = File::factory()->create([
        'owner_id' => $user->id,
        'folder_id' => $user->getRootFolder()->id,
    ]);

    $accessibleFiles = GetAccessibleFiles::run($user);

    expect($accessibleFiles)->toHaveCount(1);
    expect($accessibleFiles->first()->relationLoaded('owner'))->toBeTrue();
    expect($accessibleFiles->first()->owner->id)->toBe($user->id);
});
