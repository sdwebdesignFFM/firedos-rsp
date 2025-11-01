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
    $user = createAdmin();

    $subFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $unrelatedFolder = Folder::factory()->create();

    actingAs($user)
        ->get(route('folders.index'))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Folders/Index')
                ->has('folders', 2)
                ->where('folders.0.id', $user->getSharedFolder()->id)
                ->where('folders.1.id', $subFolder->id)
        );
});

it('has a list of accessible folders for a shared folder', function () {
    $user = createAdmin();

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

    actingAs($user)
        ->get(route('folders.show', $user->getSharedFolder()->id))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Folders/Index')
                ->has('folders', 2)
                ->where('folders.0.id', $assignedFolder->id)
                ->where('folders.1.id', $groupAssignedFolder->id)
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
                ],
            ],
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
                ],
            ],
            'groupShares' => [
                [
                    'group_id' => $group->id,
                    'permission' => SharePermissionType::READ->value,
                ],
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
            fn (AssertableInertia $page) => $page
                ->component('Folders/Index')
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
                ],
            ],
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

    // TODO
    // actingAs($otherAdmin)
    //     ->delete(route('folders.destroy', $folder->id))
    //     ->assertForbidden();

    // assertModelMissing($folder);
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
            'groupShares' => [],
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

it('prevents moving a folder into itself', function () {
    $user = createAdmin();

    $folder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $data = [
        'name' => $folder->name,
        'parentId' => $folder->id, // Trying to move folder into itself
    ];

    actingAs($user)
        ->put(route('folders.update', $folder->id), $data)
        ->assertSessionHasErrors(['parentId']);

    // Verify the folder wasn't moved
    expect($folder->fresh()->parent_id)->not()->toBe($folder->id);
});

it('prevents moving a folder into its direct child', function () {
    $user = createAdmin();

    $parentFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $childFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $parentFolder->id,
    ]);

    $data = [
        'name' => $parentFolder->name,
        'parentId' => $childFolder->id, // Trying to move parent into its child
    ];
    ray('childFolder', $childFolder->id);
    ray('parentFolder', $parentFolder->id);
    actingAs($user)
        ->put(route('folders.update', $parentFolder->id), $data)
        ->assertSessionHasErrors(['parentId']);

    // Verify the folder wasn't moved
    expect($parentFolder->fresh()->parent_id)->not()->toBe($childFolder->id);
});

it('prevents moving a folder into its deep descendant', function () {
    $user = createAdmin();

    // Create a hierarchy: root -> level1 -> level2 -> level3
    $level1 = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $level2 = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $level1->id,
    ]);

    $level3 = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $level2->id,
    ]);

    $data = [
        'name' => $level1->name,
        'parentId' => $level3->id, // Trying to move level1 into its grandchild
    ];

    actingAs($user)
        ->put(route('folders.update', $level1->id), $data)
        ->assertSessionHasErrors(['parentId']);

    // Verify the folder wasn't moved
    expect($level1->fresh()->parent_id)->not()->toBe($level3->id);
});

it('allows moving a folder to a non-descendant folder', function () {
    $user = createAdmin();

    // Create two separate branches
    $branch1 = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
        'name' => 'Branch 1',
    ]);

    $branch2 = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
        'name' => 'Branch 2',
    ]);

    $data = [
        'name' => $branch1->name,
        'parentId' => $branch2->id, // Moving branch1 into branch2 (valid move)
    ];

    actingAs($user)
        ->put(route('folders.update', $branch1->id), $data)
        ->assertSessionDoesntHaveErrors()
        ->assertRedirect();

    // Verify the folder was moved
    expect($branch1->fresh()->parent_id)->toBe($branch2->id);
});

it('allows moving a folder to root level', function () {
    $user = createAdmin();

    $parentFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $childFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $parentFolder->id,
        'name' => 'Child Folder',
    ]);

    $data = [
        'name' => $childFolder->name,
        'parentId' => $user->getRootFolder()->id, // Moving to root
    ];

    actingAs($user)
        ->put(route('folders.update', $childFolder->id), $data)
        ->assertSessionDoesntHaveErrors()
        ->assertRedirect();

    // Verify the folder was moved to root
    expect($childFolder->fresh()->parent_id)->toBe($user->getRootFolder()->id);
});

it('prevents circular reference when swapping two folders', function () {
    $user = createAdmin();

    // Create folder A with child B
    $folderA = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
        'name' => 'Folder A',
    ]);

    $folderB = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $folderA->id,
        'name' => 'Folder B',
    ]);

    // Try to move A into B (which would create a circular reference)
    $data = [
        'name' => $folderA->name,
        'parentId' => $folderB->id,
    ];

    actingAs($user)
        ->put(route('folders.update', $folderA->id), $data)
        ->assertSessionHasErrors(['parentId']);

    // Verify hierarchy remains unchanged
    expect($folderA->fresh()->parent_id)->toBe($user->getRootFolder()->id);
    expect($folderB->fresh()->parent_id)->toBe($folderA->id);
});

// Performance optimization tests: Verify appended attributes are properly transported to frontend

it('returns root folder with breadcrumbs and permissions in index', function () {
    $user = createAdmin();

    actingAs($user)
        ->get(route('folders.index'))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Folders/Index')
                ->has('folder.breadcrumbs')
                ->has('folder.can_write_by_user')
                ->has('folder.can_delete_by_user')
        );
});

it('returns folder list with permissions but not breadcrumbs in index', function () {
    $user = createAdmin();

    Folder::factory()->count(3)->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    actingAs($user)
        ->get(route('folders.index'))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Folders/Index')
                ->has('folders', 4) // 3 created + 1 shared folder
                ->has('folders.0.can_write_by_user')
                ->has('folders.0.can_delete_by_user')
                ->missing('folders.0.breadcrumbs')
        );
});

it('returns current folder with breadcrumbs and permissions in show', function () {
    $user = createAdmin();

    $folder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    actingAs($user)
        ->get(route('folders.show', $folder))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Folders/Index')
                ->has('folder.breadcrumbs')
                ->has('folder.can_write_by_user')
                ->has('folder.can_delete_by_user')
        );
});

it('returns subfolder list with permissions in show', function () {
    $user = createAdmin();

    $parentFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    Folder::factory()->count(2)->create([
        'owner_id' => $user->id,
        'parent_id' => $parentFolder->id,
    ]);

    actingAs($user)
        ->get(route('folders.show', $parentFolder))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Folders/Index')
                ->has('folders', 2)
                ->has('folders.0.can_write_by_user')
                ->has('folders.0.can_delete_by_user')
                ->missing('folders.0.breadcrumbs')
        );
});

it('returns folder with owner and share relationships loaded', function () {
    $user = createAdmin();
    $otherUser = createStaff();

    $folder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $folder->shares()->create([
        'shared_with_id' => $otherUser->id,
        'permission' => SharePermissionType::WRITE,
    ]);

    actingAs($user)
        ->get(route('folders.show', $folder))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Folders/Index')
                ->has('folder.owner')
                ->has('folder.shares')
                ->has('folder.shares.0.shared_with_user')
        );
});

it('returns folders with share relationships loaded in index', function () {
    $user = createAdmin();
    $otherUser = createStaff();

    $folder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $folder->shares()->create([
        'shared_with_id' => $otherUser->id,
        'permission' => SharePermissionType::READ,
    ]);

    actingAs($user)
        ->get(route('folders.index'))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Folders/Index')
                ->has('folders.1.shares')
                ->has('folders.1.owner')
        );
});
