<?php

use App\Models\Enums\SharePermissionType;
use App\Models\Folder;
use App\Models\Group;
use App\Models\User;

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
