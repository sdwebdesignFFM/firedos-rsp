<?php

use App\Models\Enums\SharePermissionType;
use App\Models\Folder;
use App\Models\Group;
use App\Models\User;

it('can share a model with users and groups', function () {
    $owner = User::factory()->create();

    $anotherUser = User::factory()->create();
    $group = Group::factory()
        ->hasAttached(User::factory())
        ->create();

    $folder = Folder::factory()->create([
        'owner_id' => $owner->id,
    ]);

    $shares = $folder->share(
        [
            [
                'id' => $anotherUser->id,
                'permission' => SharePermissionType::READ->value
            ]
        ],
        [
            [
                'id' => $group->id,
                'permission' => SharePermissionType::WRITE->value
            ]
        ],
    );

    expect($shares)->toHaveCount(2);

    expect($shares->first())
        ->shared_with_id->toBe($anotherUser->id)
        ->owner_id->toBe($owner->id)
        ->group_id->toBeNull()
        ->shareable_id->toBe($folder->id);

    expect($shares->last())
        ->user_id->toBeNull()
        ->owner_id->toBe($owner->id)
        ->group_id->toBe($group->id)
        ->shareable_id->toBe($folder->id);
});
