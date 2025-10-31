<?php

use App\Models\Enums\SharePermissionType;
use App\Models\Folder;
use App\Models\Group;
use App\Models\Share;
use App\Models\User;

it('can share a model with users and groups', function () {
    $owner = User::factory()->create();

    $anotherUser = User::factory()->create();
    $group = Group::factory()
        ->hasAttached(User::factory())
        ->create();

    $folder = $owner->getRootFolder();

    $shares = $folder->share(
        [
            [
                'id' => $anotherUser->id,
            ],
        ],
        [
            [
                'id' => $group->id,
            ],
        ],
        SharePermissionType::WRITE->value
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

it('should delete all shares if a model gets deleted', function () {
    $user = User::factory()->create();

    $sharedFolder = Folder::factory()->create();
    $share = Share::factory()
        ->for($sharedFolder, 'shareable')
        ->create([
            'shared_with_id' => $user->id,
            'permission' => SharePermissionType::DELETE,
        ]);

    $this->assertModelExists($share);

    $sharedFolder->delete();

    $this->assertModelMissing($sharedFolder);
    $this->assertModelMissing($share);
});
