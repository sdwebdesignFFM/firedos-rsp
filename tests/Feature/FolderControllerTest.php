<?php

use App\Models\Folder;
use App\Models\Group;
use App\Models\Share;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

it('has a list of accessible root folders', function () {
    $user = User::factory()->create();
    $ownRootFolder = Folder::factory()->create([
        'user_id' => $user->id,
        'parent_id' => null,
    ]);
    $unrelatedRootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);

    $assignedRootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);
    $share = Share::factory()->create([
        'shared_with_id' => $user->id,
        'folder_id' => $assignedRootFolder->id,
    ]);

    $groupAssignedRootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);
    $group = Group::factory()->hasAttached($user)->create();
    $groupShare = Share::factory()->create([
        'group_id' => $group->id,
        'folder_id' => $groupAssignedRootFolder->id,
    ]);

    $this->actingAs($user)
        ->get(route('folders.index'))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Folders/Index')
                ->has('folders', 3)
                ->where('folders.0.id', $ownRootFolder->id)
                ->where('folders.1.id', $assignedRootFolder->id)
                ->where('folders.2.id', $groupAssignedRootFolder->id)
        );
});

it('has a list of accessible subfolders for a given folder', function () {
    $user = User::factory()->create();
    $ownRootFolder = Folder::factory()->create([
        'user_id' => $user->id,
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
    $share = Share::factory()->create([
        'shared_with_id' => $user->id,
        'folder_id' => $assignedSubFolderFromUnrelatedRootFolder->id,
    ]);

    $assignedSubFolder = Folder::factory()->create([
        'user_id' => $user->id,
        'parent_id' => $assignedSubFolderFromUnrelatedRootFolder->id,
    ]);
    $subFolderShare = Share::factory()->create([
        'shared_with_id' => $user->id,
        'folder_id' => $assignedSubFolder->id,
    ]);

    $this->actingAs($user)
        ->get(route('folders.show', $assignedSubFolderFromUnrelatedRootFolder->virtualPath))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Folders/Show')
                ->has(
                    'folder',
                    fn (AssertableInertia $page) => $page
                        ->where('id', $assignedSubFolderFromUnrelatedRootFolder->id)
                        ->where('name', $assignedSubFolderFromUnrelatedRootFolder->name)
                        ->where('slug', $assignedSubFolderFromUnrelatedRootFolder->slug)
                        ->where('parent_id', $assignedSubFolderFromUnrelatedRootFolder->parent_id)
                        ->etc()
                )
                ->has('folders', 1)
                ->where('folders.0.id', $assignedSubFolder->id)
        );
});

it('should deny access to a given folder', function () {
    $user = User::factory()->create();
    $ownRootFolder = Folder::factory()->create([
        'user_id' => $user->id,
        'parent_id' => null,
    ]);

    $unrelatedRootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);

    $this->actingAs($user)
        ->get(route('folders.show', $unrelatedRootFolder->virtualPath))
        ->assertForbidden();
});
