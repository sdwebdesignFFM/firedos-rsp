<?php

use App\Actions\GetAccessibleFolders;
use App\Models\Folder;

it('shows immediate children when navigating in move mode', function () {
    $user = createStaff();
    $rootFolder = $user->getRootFolder();

    // Create parent folder with children
    $parentFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $rootFolder->id,
    ]);

    $childFolder1 = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $parentFolder->id,
    ]);

    $childFolder2 = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $parentFolder->id,
    ]);

    // Create another folder to move
    $folderToMove = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $rootFolder->id,
    ]);

    // Navigate into parent folder in move mode
    $accessibleFolders = GetAccessibleFolders::forMove($user, $parentFolder, $folderToMove);

    // Should see both child folders
    expect($accessibleFolders->pluck('id'))
        ->toContain($childFolder1->id)
        ->toContain($childFolder2->id);
});

it('excludes the folder being moved from results', function () {
    $user = createStaff();
    $rootFolder = $user->getRootFolder();

    $folder1 = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $rootFolder->id,
    ]);

    $folderToMove = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $rootFolder->id,
    ]);

    $folder2 = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $rootFolder->id,
    ]);

    $accessibleFolders = GetAccessibleFolders::forMove($user, null, $folderToMove);

    // Should not see the folder being moved
    expect($accessibleFolders->pluck('id'))
        ->not->toContain($folderToMove->id)
        ->toContain($folder1->id)
        ->toContain($folder2->id);
});

it('excludes descendants of the folder being moved', function () {
    $user = createStaff();
    $rootFolder = $user->getRootFolder();

    $folderToMove = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $rootFolder->id,
    ]);

    // Create child and grandchild of folder being moved
    $childOfMovedFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $folderToMove->id,
    ]);

    $grandchildOfMovedFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $childOfMovedFolder->id,
    ]);

    // Create unrelated folder
    $unrelatedFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $rootFolder->id,
    ]);

    // Navigate into moved folder's child (should not see it or its descendants)
    $accessibleFolders = GetAccessibleFolders::forMove($user, null, $folderToMove);

    expect($accessibleFolders->pluck('id'))
        ->not->toContain($folderToMove->id)
        ->not->toContain($childOfMovedFolder->id)
        ->not->toContain($grandchildOfMovedFolder->id)
        ->toContain($unrelatedFolder->id);
});

it('includes children_count for expanders', function () {
    $user = createStaff();
    $rootFolder = $user->getRootFolder();

    $parentFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $rootFolder->id,
    ]);

    // Create 3 children
    Folder::factory(3)->create([
        'owner_id' => $user->id,
        'parent_id' => $parentFolder->id,
    ]);

    $folderToMove = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $rootFolder->id,
    ]);

    $accessibleFolders = GetAccessibleFolders::forMove($user, null, $folderToMove);

    $folder = $accessibleFolders->firstWhere('id', $parentFolder->id);

    expect($folder->children_count)->toBe(3);
});

it('regular browsing unaffected when no exclusion provided', function () {
    $user = createStaff();
    $rootFolder = $user->getRootFolder();

    $folder1 = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $rootFolder->id,
    ]);

    $folder2 = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $rootFolder->id,
    ]);

    // Call existing run() method - should work as before
    $accessibleFoldersOld = GetAccessibleFolders::run($user);

    // Call new forMove() without exclusion - should return same results
    $accessibleFoldersNew = GetAccessibleFolders::forMove($user, null, null);

    expect($accessibleFoldersOld->pluck('id')->sort()->values())
        ->toEqual($accessibleFoldersNew->pluck('id')->sort()->values());
});

it('root listing in move mode shows only top-level folders', function () {
    $user = createStaff();
    $rootFolder = $user->getRootFolder();

    // Create top-level folder
    $topLevelFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $rootFolder->id,
    ]);

    // Create nested child folder
    $childFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $topLevelFolder->id,
    ]);

    // Create folder to move
    $folderToMove = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $rootFolder->id,
    ]);

    // Get root listing in move mode
    $accessibleFolders = GetAccessibleFolders::forMove($user, null, $folderToMove);

    // Should see only top-level folders, not nested children
    expect($accessibleFolders->pluck('id'))
        ->toContain($topLevelFolder->id)
        ->not->toContain($childFolder->id) // Child should not appear at root level
        ->not->toContain($folderToMove->id); // Excluded folder
});
