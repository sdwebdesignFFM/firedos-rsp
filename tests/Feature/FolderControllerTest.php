<?php

use App\Models\Enums\SharePermissionType;
use App\Models\Folder;
use App\Models\Group;
use App\Models\Share;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

it('has a list of accessible root folders', function () {
    $user = User::factory()->create();
    $ownRootFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => null,
    ]);
    $unrelatedRootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);

    $assignedRootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);
    $assignedRootFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $groupAssignedRootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);
    $group = Group::factory()->hasAttached($user)->create();
    $groupAssignedRootFolder->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ,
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

it('can create a new root folder', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('folders.store'), [
            'name' => 'New Folder',
        ])
        ->assertRedirect(route('folders.index'));
});

it('can create a new subfolder', function () {
    $user = User::factory()->create();
    $parentFolder = Folder::factory()->create([
        'owner_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->post(route('folders.store'), [
            'name' => 'New Folder',
            'parentId' => $parentFolder->id,
        ])
        ->assertRedirect();
});

it('can create a new folder and share it with internal users and groups', function () {
    $user = User::factory()->create();
    $parentFolder = Folder::factory()->create([
        'owner_id' => $user->id,
    ]);

    $anotherUser = User::factory()->create();
    $group = Group::factory()->create();

    $this->actingAs($user)
        ->post(route('folders.store'), [
            'name' => 'New Folder',
            'parentId' => $parentFolder->id,
            'shareWithUsers' => [
                [
                    'id' => $anotherUser->id,
                    'permission' => SharePermissionType::READ->value,
                ]
            ],
            'shareWithGroups' => [
                [
                    'id' => $group->id,
                    'permission' => SharePermissionType::READ->value,
                ]
            ],
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('folders', [
        'name' => 'New Folder',
        'parent_id' => $parentFolder->id,
    ]);

    $this->assertDatabaseHas('shares', [
        'shareable_id' => $parentFolder->children()->first()->id,
        'shared_with_id' => $anotherUser->id,
    ]);

    $this->assertDatabaseHas('shares', [
        'shareable_id' => $parentFolder->children()->first()->id,
        'group_id' => $group->id,
    ]);
});

it('can not create a new subfolder if the user has no assignment to parent folder', function () {
    $parentFolder = Folder::factory()->create();
    $this->actingAs(User::factory()->create())
        ->post(route('folders.store'), [
            'name' => 'New Folder',
            'parentId' => $parentFolder->id,
        ])
        ->assertInvalid('parentId');
});

it('can update a folders name', function () {
    $user = User::factory()->create();
    $rootFolder = Folder::factory()->create([
        'owner_id' => $user->id,
    ]);

    $data = [
        'name' => 'New Folder Name',
    ];

    $this->actingAs($user)
        ->put(route('folders.update', $rootFolder->id), $data)
        ->assertRedirect();

    expect($rootFolder->fresh()->name)->toBe($data['name']);
});

it('has a list of accessible subfolders for a given folder', function () {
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
    $share = Share::factory()
        ->for($assignedSubFolderFromUnrelatedRootFolder, 'shareable')
        ->create([
            'shared_with_id' => $user->id,
        ]);

    $assignedSubFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $assignedSubFolderFromUnrelatedRootFolder->id,
    ]);
    $subFolderShare = Share::factory()
        ->for($assignedSubFolder, 'shareable')
        ->create([
            'shared_with_id' => $user->id,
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
        'owner_id' => $user->id,
        'parent_id' => null,
    ]);

    $unrelatedRootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);

    $this->actingAs($user)
        ->get(route('folders.show', $unrelatedRootFolder->virtualPath))
        ->assertForbidden();
});

it('can delete a new folder', function () {
    $user = User::factory()->create();
    $rootFolder = Folder::factory()->create([
        'owner_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->delete(route('folders.destroy', $rootFolder->id))
        ->assertRedirect();
});
