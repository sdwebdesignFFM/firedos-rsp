<?php

use App\Models\Enums\SharePermissionType;
use App\Models\File;
use App\Models\Folder;
use App\Models\Group;
use App\Models\User;
use App\Notifications\FileSharedInternalNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\postJson;

it('should create a share for a folder', function () {
    $user = User::factory()->create();
    $group = Group::factory()->create();
    $anotherUser = User::factory()->create();
    $sharedSubFolder = Folder::factory()->create([
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $data = [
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
    ];

    $this->actingAs($anotherUser)
        ->post(route('folders.shares.upsert', $sharedSubFolder), $data)
        ->assertForbidden();

    $this->actingAs($user)
        ->post(route('folders.shares.upsert', $sharedSubFolder), $data)
        ->assertRedirect();

    $this->assertDatabaseCount('shares', 2);
    $this->assertDatabaseHas('shares', [
        'shareable_id' => $sharedSubFolder->id,
        'shareable_type' => 'folder',
        'shared_with_id' => $anotherUser->id,
        'permission' => SharePermissionType::READ,
    ]);
    $this->assertDatabaseHas('shares', [
        'shareable_id' => $sharedSubFolder->id,
        'shareable_type' => 'folder',
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ,
    ]);
});

it('should update a share for a folder', function () {
    $user = User::factory()->create();
    $group = Group::factory()->create();
    $sharedSubFolder = Folder::factory()->create([
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $userToShareWith = User::factory()->create();
    $share = $sharedSubFolder->shares()->create([
        'owner_id' => $user->id,
        'shared_with_id' => $userToShareWith->id,
        'permission' => SharePermissionType::WRITE,
    ]);
    $groupShare = $sharedSubFolder->shares()->create([
        'owner_id' => $user->id,
        'group_id' => $group->id,
        'permission' => SharePermissionType::WRITE,
    ]);

    $data = [
        'userShares' => [
            [
                'internal_user_id' => $userToShareWith->id,
                'permission' => SharePermissionType::READ->value,
            ]
        ],
        'groupShares' => [
            [
                'group_id' => $group->id,
                'permission' => SharePermissionType::READ->value,
            ]
        ],
    ];

    $this->actingAs($user)
        ->post(route('folders.shares.upsert', $sharedSubFolder), $data)
        ->assertRedirect();

    $this->assertDatabaseCount('shares', 2);
    $this->assertDatabaseHas('shares', [
        'shareable_id' => $sharedSubFolder->id,
        'shareable_type' => 'folder',
        'shared_with_id' => $userToShareWith->id,
        'permission' => SharePermissionType::READ,
    ]);
    $this->assertDatabaseHas('shares', [
        'shareable_id' => $sharedSubFolder->id,
        'shareable_type' => 'folder',
        'group_id' => $group->id,
        'permission' => SharePermissionType::READ,
    ]);
});

it('should delete a share for a folder', function () {
    $user = User::factory()->create();
    $anotherUser = User::factory()->create();
    $thirdUser = User::factory()->create();

    $sharedSubFolder = Folder::factory()->create([
        'parent_id' => $user->getRootFolder()->id,
    ]);
    $existingShare = $sharedSubFolder->shares()->create([
        'owner_id' => $user->id,
        'shared_with_id' => $thirdUser->id,
        'permission' => SharePermissionType::READ,
    ]);
    $this->assertDatabaseCount('shares', 1);

    $data = [
        'userShares' => [
            [
                'internal_user_id' => $anotherUser->id,
                'permission' => SharePermissionType::READ->value,
            ],
            [
                'internal_user_id' => $thirdUser->id,
                'permission' => SharePermissionType::READ->value,
            ]
        ],
    ];

    $this->actingAs($anotherUser)
        ->post(route('folders.shares.upsert', $sharedSubFolder), $data)
        ->assertForbidden();

    $this->actingAs($user)
        ->post(route('folders.shares.upsert', $sharedSubFolder), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('shares', [
        'shareable_id' => $sharedSubFolder->id,
        'shareable_type' => 'folder',
        'shared_with_id' => $anotherUser->id,
        'permission' => SharePermissionType::READ,
    ]);

    $this->assertDatabaseCount('shares', 2);
});

it('should share a folder recursively', function () {
    $user = createPartner();
    $anotherUser = createPartner();

    actingAs($user);
    $subFolder = Folder::factory()->create([
        'parent_id' => $user->getRootFolder()->id,
    ]);
    $subSubFolder = Folder::factory()->create([
        'parent_id' => $subFolder->id,
    ]);

    $fileOfSubSubFolder = File::factory()->create([
        'folder_id' => $subSubFolder->id,
    ]);

    expect($user->ownedFolders())
        ->count()->toBe(4);

    Notification::fake();
    Mail::fake();
    postJson(route('folders.shares.upsert', $subFolder), [
        'userShares' => [
            [
                'internal_user_id' => $anotherUser->id,
                'permission' => SharePermissionType::READ->value,
            ]
        ],
    ]);

    expect($subSubFolder->shares()->get())
        ->count()->toBe(1)
        ->first()->shared_with_id->toBe($anotherUser->id);

    Notification::assertSentToTimes($anotherUser, FileSharedInternalNotification::class, 1);
    Mail::assertQueuedCount(0);
    expect($fileOfSubSubFolder->shares()->get())
        ->count()->toBe(1)
        ->first()->shared_with_id->toBe($anotherUser->id);
});

it('should only send one notification when sharing a folder with nested content', function () {
    $owner = createPartner();
    $sharedWithUser = createPartner();

    actingAs($owner);

    // Create a folder structure with files
    $parentFolder = Folder::factory()->create([
        'parent_id' => $owner->getRootFolder()->id,
    ]);

    // Add some files to the parent folder
    $file1 = File::factory()->create([
        'folder_id' => $parentFolder->id,
    ]);
    $file2 = File::factory()->create([
        'folder_id' => $parentFolder->id,
    ]);

    // Add a subfolder with files
    $subFolder = Folder::factory()->create([
        'parent_id' => $parentFolder->id,
    ]);

    $subFile1 = File::factory()->create([
        'folder_id' => $subFolder->id,
    ]);

    Notification::fake();
    Mail::fake();

    // Share the parent folder
    postJson(route('folders.shares.upsert', $parentFolder), [
        'userShares' => [
            [
                'internal_user_id' => $sharedWithUser->id,
                'permission' => SharePermissionType::READ->value,
            ]
        ],
        'message' => 'Check out these files!'
    ]);

    // Verify shares were created for all items
    expect($parentFolder->shares()->get())->toHaveCount(1);
    expect($file1->shares()->get())->toHaveCount(1);
    expect($file2->shares()->get())->toHaveCount(1);
    expect($subFolder->shares()->get())->toHaveCount(1);
    expect($subFile1->shares()->get())->toHaveCount(1);

    // Verify only one notification was sent
    Notification::assertSentToTimes($sharedWithUser, FileSharedInternalNotification::class, 1);

    // Verify the notification content
    Notification::assertSentTo($sharedWithUser, function (FileSharedInternalNotification $notification) use ($parentFolder, $owner) {
        return $notification->shareable->is($parentFolder) &&
            $notification->sharedBy->is($owner);
    });
});

it('should only send one notification per group member when sharing a folder with nested content', function () {
    $owner = createPartner();
    $group = Group::factory()->create();

    // Create three users in the group
    $groupMember1 = createPartner();
    $groupMember2 = createPartner();
    $groupMember3 = createPartner();

    $group->users()->attach([
        $groupMember1->id,
        $groupMember2->id,
        $groupMember3->id,
    ]);

    actingAs($owner);

    // Create a folder structure with files
    $parentFolder = Folder::factory()->create([
        'parent_id' => $owner->getRootFolder()->id,
    ]);

    // Add some files and a subfolder
    $file1 = File::factory()->create(['folder_id' => $parentFolder->id]);
    $subFolder = Folder::factory()->create(['parent_id' => $parentFolder->id]);
    $subFile1 = File::factory()->create(['folder_id' => $subFolder->id]);

    Notification::fake();
    Mail::fake();

    // Share the parent folder with the group
    postJson(route('folders.shares.upsert', $parentFolder), [
        'groupShares' => [
            [
                'group_id' => $group->id,
                'permission' => SharePermissionType::READ->value,
            ]
        ],
        'message' => 'Group share test'
    ]);

    // Verify shares were created for all items
    expect($parentFolder->shares()->get())->toHaveCount(1);
    expect($file1->shares()->get())->toHaveCount(1);
    expect($subFolder->shares()->get())->toHaveCount(1);
    expect($subFile1->shares()->get())->toHaveCount(1);

    // Verify each group member received exactly one notification
    Notification::assertSentToTimes($groupMember1, FileSharedInternalNotification::class, 1);
    Notification::assertSentToTimes($groupMember2, FileSharedInternalNotification::class, 1);
    Notification::assertSentToTimes($groupMember3, FileSharedInternalNotification::class, 1);

    // Verify the notification content for one of the group members
    Notification::assertSentTo($groupMember1, function (FileSharedInternalNotification $notification) use ($parentFolder, $owner) {
        return $notification->shareable->is($parentFolder) &&
            $notification->sharedBy->is($owner);
    });
});
