<?php

use App\Models\Enums\SharePermissionType;
use App\Models\Folder;
use App\Models\Group;
use App\Models\Share;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertModelExists;
use function Pest\Laravel\assertModelMissing;

it('has a list of accessible folders', function () {
    $user = User::factory()->create();
    $subFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $unrelatedFolder = Folder::factory()->create();

    $assignedFolder = Folder::factory()->create();
    $assignedFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $groupAssignedFolder = Folder::factory()->create();
    $group = Group::factory()->hasAttached($user)->create();
    $groupAssignedFolder->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ,
    ]);

    $this->actingAs($user)
        ->get(route('folders.index'))
        ->assertOk()
        ->assertInertia(
            fn(AssertableInertia $page) => $page
                ->component('Folders/Index')
                ->has('folders', 3)
                ->where('folders.0.id', $subFolder->id)
                ->where('folders.1.id', $assignedFolder->id)
                ->where('folders.2.id', $groupAssignedFolder->id)
        );
});

it('has a list of accessible folders as json', function () {
    $user = User::factory()->create();
    $subFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $unrelatedFolder = Folder::factory()->create();

    $assignedFolder = Folder::factory()->create();
    $assignedFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);

    $groupAssignedFolder = Folder::factory()->create();
    $group = Group::factory()->hasAttached($user)->create();
    $groupAssignedFolder->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ,
    ]);

    $this->actingAs($user)
        ->getJson(route('folders.index'))
        ->assertOk()
        ->assertJsonStructure([
            'folders' => [
                '*' => [
                    'id',
                ]
            ]
        ]);
});

it('can create a new subfolder', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('folders.store'), [
            'name' => 'New Folder',
            'parentId' => $user->getRootFolder()->id,
        ])
        ->assertRedirect();
});

it('can create a new folder and share it with internal users and groups', function () {
    $user = User::factory()->create();

    $anotherUser = User::factory()->create();
    $group = Group::factory()->create();

    $this->actingAs($user)
        ->post(route('folders.store'), [
            'name' => 'New Folder',
            'parentId' => $user->getRootFolder()->id,
            'userShares' => [
                [
                    'internal_user_id' => $anotherUser->id,
                    'permission' => SharePermissionType::READ->value,
                ]
            ],
            'groupShares' => [
                [
                    'group_id' => $group->id,
                    'permission' => SharePermissionType::READ->value,
                ]
            ],
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('folders', [
        'name' => 'New Folder',
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $this->assertDatabaseHas('shares', [
        'shareable_id' => $user->getRootFolder()->children()->first()->id,
        'shared_with_id' => $anotherUser->id,
    ]);

    $this->assertDatabaseHas('shares', [
        'shareable_id' => $user->getRootFolder()->children()->first()->id,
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
    $folder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $data = [
        'name' => 'New Folder Name',
    ];

    $this->actingAs($user)
        ->put(route('folders.update', $folder->id), $data)
        ->assertRedirect();

    expect($folder->fresh()->name)->toBe($data['name']);
});

it('has a list of accessible subfolders for a given folder', function () {
    $user = User::factory()->create();

    $unrelatedRootFolder = Folder::factory()->create()->parent()->first();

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
        ->get(route('folders.show', $assignedSubFolderFromUnrelatedRootFolder->id))
        ->assertOk()
        ->assertInertia(
            fn(AssertableInertia $page) => $page
                ->component('Folders/Index')
                ->has(
                    'folder',
                    fn(AssertableInertia $page) => $page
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

it('should list the folder structure when the request wants json', function () {
    $user = User::factory()->create();

    $unrelatedRootFolder = Folder::factory()->create()->parent()->first();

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
        ->getJson(route('folders.show', $assignedSubFolderFromUnrelatedRootFolder->id))
        ->assertOk()
        ->assertJsonStructure([
            'folder' => [
                'id',
            ],
            'folders' => [
                '*' => [
                    'id',
                ]
            ]
        ]);
});

it('should deny access to a given folder', function () {
    $user = User::factory()->create();

    $unrelatedRootFolder = Folder::factory()->create([
        'parent_id' => null,
    ]);

    $this->actingAs($user)
        ->get(route('folders.show', $unrelatedRootFolder->id))
        ->assertForbidden();
});

it('can delete a folder', function () {
    $user = User::factory()->create();
    $folder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $this->actingAs($user)
        ->delete(route('folders.destroy', $folder->id))
        ->assertRedirect();

    $this->assertModelMissing($folder);
});

it('cannot delete a folder if the user does not have delete permission', function () {
    $admin = createAdmin();
    $otherAdmin = createAdmin();

    $folder = Folder::factory()->create([
        'owner_id' => $admin->id,
        'parent_id' => $admin->getRootFolder()->id,
    ]);

    actingAs($otherAdmin)
        ->delete(route('folders.destroy', $folder->id))
        ->assertForbidden();

    assertModelExists($folder);

    $share = Share::factory()
        ->for($admin, 'owner')
        ->for($folder, 'shareable')
        ->create([
            'shared_with_id' => $otherAdmin->id,
            'permission' => SharePermissionType::WRITE,
        ]);

    actingAs($otherAdmin)
        ->delete(route('folders.destroy', $folder->id))
        ->assertForbidden();

    assertModelExists($folder);

    $share->update([
        'permission' => SharePermissionType::DELETE,
    ]);

    actingAs($otherAdmin)
        ->delete(route('folders.destroy', $folder->id))
        ->assertRedirect();

    assertModelMissing($folder);
});

it('should not delete inherited shares when a folder is created', function () {
    $owner = createStaff();
    $sharedWithUser = createStaff();

    $folder = Folder::factory()->create([
        'owner_id' => $owner->id,
        'parent_id' => $owner->getRootFolder()->id,
    ]);

    $share = Share::factory()
        ->for($folder, 'shareable')
        ->create([
            'shared_with_id' => $sharedWithUser->id,
        ]);
    expect($folder->shares)->toHaveCount(1);

    actingAs($owner)
        ->post(route('folders.store'), [
            'name' => 'New Folder',
            'parentId' => $folder->id,
            'groupShares' => []
        ])
        ->assertRedirect();

    expect($folder->fresh()->shares)->toHaveCount(1);
    expect($folder->children()->first()->shares)->toHaveCount(1);
});

it('cannot be updated if it is a onedrive folder', function () {
    $user = User::factory()->create();
    $folder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
        'onedrive_id' => '123',
    ]);

    $data = [
        'name' => 'New Folder Name',
    ];

    $this->actingAs($user)
        ->put(route('folders.update', $folder->id), $data)
        ->assertForbidden();

    expect($folder->fresh()->name)->not()->toBe($data['name']);
});

it('cannot be deleted if it is a onedrive folder', function () {
    $user = User::factory()->create();
    $folder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
        'onedrive_id' => '123',
    ]);

    $this->actingAs($user)
        ->delete(route('folders.destroy', $folder->id))
        ->assertForbidden();

    $this->assertModelExists($folder);
});

it('should redirect to the index page folder is the root folder', function () {
    $user = createAdmin();

    $folder = $user->getRootFolder();

    actingAs($user)
        ->get(route('folders.show', $folder->id))
        ->assertRedirect(route('folders.index'));
});

it('should redirect to the index page if parent folder is the root folder when deleting a folder', function () {
    $user = createAdmin();

    $folder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    actingAs($user)
        ->delete(route('folders.destroy', $folder->id))
        ->assertRedirect(route('folders.index'));
});
