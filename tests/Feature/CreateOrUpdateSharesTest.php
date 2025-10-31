<?php

use App\Actions\CreateOrUpdateShares;
use App\Mail\FileSharedExternalMail;
use App\Models\Enums\SharePermissionType;
use App\Models\ExternalUser;
use App\Models\File;
use App\Models\Folder;
use App\Models\Group;
use App\Models\Share;
use App\Notifications\FileSharedInternalNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

use function Pest\Laravel\assertModelMissing;

beforeEach(function () {
    $this->owner = createPartner();
    $this->sharedWithUser = createPartner();
    $this->group = Group::factory()->create();
});

it('creates a user share for a file', function () {
    $file = File::factory()->create([
        'owner_id' => $this->owner->id,
    ]);

    $userShares = [
        [
            'internal_user_id' => $this->sharedWithUser->id,
            'permission' => SharePermissionType::READ->value,
        ],
    ];

    $shares = CreateOrUpdateShares::run($file, $userShares, [], $this->owner, null);

    expect($shares)->toHaveCount(1);
    expect($file->shares)->toHaveCount(1);
    expect($file->shares->first()->shared_with_id)->toBe($this->sharedWithUser->id);
    expect($file->shares->first()->permission)->toBe(SharePermissionType::READ);
});

it('creates a group share for a file', function () {
    $file = File::factory()->create([
        'owner_id' => $this->owner->id,
    ]);

    $groupShares = [
        [
            'group_id' => $this->group->id,
            'permission' => SharePermissionType::WRITE->value,
        ],
    ];

    $shares = CreateOrUpdateShares::run($file, [], $groupShares, $this->owner, null);

    expect($shares)->toHaveCount(1);
    expect($file->shares)->toHaveCount(1);
    expect($file->shares->first()->group_id)->toBe($this->group->id);
    expect($file->shares->first()->permission)->toBe(SharePermissionType::WRITE);
});

it('updates an existing share', function () {
    $file = File::factory()->create([
        'owner_id' => $this->owner->id,
    ]);

    $existingShare = Share::factory()->create([
        'owner_id' => $this->owner->id,
        'shareable_id' => $file->id,
        'shareable_type' => $file->getMorphClass(),
        'shared_with_id' => $this->sharedWithUser->id,
        'permission' => SharePermissionType::READ,
    ]);

    $userShares = [
        [
            'internal_user_id' => $this->sharedWithUser->id,
            'permission' => SharePermissionType::WRITE->value,
            'external_user_id' => null,
        ],
    ];

    CreateOrUpdateShares::run($file, $userShares, [], $this->owner, null);

    expect($existingShare->fresh()->permission)->toBe(SharePermissionType::WRITE);
});

it('removes unassigned shares', function () {
    $file = File::factory()->create([
        'owner_id' => $this->owner->id,
    ]);

    $existingShare = Share::factory()->create([
        'owner_id' => $this->owner->id,
        'shareable_id' => $file->id,
        'shareable_type' => $file->getMorphClass(),
        'shared_with_id' => $this->sharedWithUser->id,
        'permission' => SharePermissionType::READ,
    ]);

    CreateOrUpdateShares::run($file, [], [], $this->owner, null);

    expect($file->fresh()->shares)->toBeEmpty();
    assertModelMissing($existingShare);
});

it('creates an external user share', function () {
    Mail::fake();

    $file = File::factory()->create([
        'owner_id' => $this->owner->id,
    ]);

    $userShares = [
        [
            'external_email' => 'external@example.com',
            'permission' => SharePermissionType::READ->value,
        ],
    ];

    CreateOrUpdateShares::run($file, $userShares, [], $this->owner, null);

    $externalUser = ExternalUser::where('email', 'external@example.com')->first();
    expect($externalUser)->not->toBeNull();
    expect($file->shares)->toHaveCount(1);
    expect($file->shares->first()->external_user_id)->toBe($externalUser->id);

    Mail::assertQueued(FileSharedExternalMail::class);
});

it('shares all files within a folder', function () {
    $folder = Folder::factory()->create([
        'parent_id' => $this->owner->getRootFolder()->id,
        'owner_id' => $this->owner->id,
    ]);

    $file1 = File::factory()->create([
        'folder_id' => $folder->id,
        'owner_id' => $this->owner->id,
    ]);

    $file2 = File::factory()->create([
        'folder_id' => $folder->id,
        'owner_id' => $this->owner->id,
    ]);

    $userShares = [
        [
            'internal_user_id' => $this->sharedWithUser->id,
            'permission' => SharePermissionType::READ->value,
        ],
    ];

    CreateOrUpdateShares::run($folder, $userShares, [], $this->owner, null);

    expect($folder->shares)->toHaveCount(1)
        ->first()->shared_with_id->toBe($this->sharedWithUser->id);
    expect($file1->shares)->toHaveCount(1)
        ->first()->shared_with_id->toBe($this->sharedWithUser->id);
    expect($file2->shares)->toHaveCount(1)
        ->first()->shared_with_id->toBe($this->sharedWithUser->id);
});

it('shares subfolders', function () {
    $parentFolder = Folder::factory()->create([
        'parent_id' => $this->owner->getRootFolder()->id,
        'owner_id' => $this->owner->id,
    ]);

    $subfolder = Folder::factory()->create([
        'parent_id' => $parentFolder->id,
        'owner_id' => $this->owner->id,
    ]);

    $userShares = [
        [
            'internal_user_id' => $this->sharedWithUser->id,
            'permission' => SharePermissionType::READ->value,
        ],
    ];

    CreateOrUpdateShares::run($parentFolder, $userShares, [], $this->owner, null);

    expect($parentFolder->shares)->toHaveCount(1)
        ->first()->shared_with_id->toBe($this->sharedWithUser->id);
    expect($subfolder->shares)->toHaveCount(1)
        ->first()->shared_with_id->toBe($this->sharedWithUser->id);
});

it('sends notifications for new internal shares', function () {
    Notification::fake();

    $file = File::factory()->create([
        'owner_id' => $this->owner->id,
    ]);

    $userShares = [
        [
            'internal_user_id' => $this->sharedWithUser->id,
            'permission' => SharePermissionType::READ->value,
        ],
    ];

    CreateOrUpdateShares::run($file, $userShares, [], $this->owner, 'Test message');

    Notification::assertSentTo(
        $this->sharedWithUser,
        FileSharedInternalNotification::class
    );
});

it('does not send notifications when withNotifications is false', function () {
    Notification::fake();

    $file = File::factory()->create([
        'owner_id' => $this->owner->id,
    ]);

    $userShares = [
        [
            'internal_user_id' => $this->sharedWithUser->id,
            'permission' => SharePermissionType::READ->value,
        ],
    ];

    CreateOrUpdateShares::run($file, $userShares, [], $this->owner, null, false);

    Notification::assertNothingSent();
});

it('should keep the inherited share if a folder was created', function () {
    // The CreateOrUpdateShares action will create shares for the folder
    // But it will also remove shares that are not in the userShares array
    // So we need to test that the share that was created for the parent folder
    // is still there after the shares for the folder are created
    $parentFolder = Folder::factory()->create([
        'parent_id' => $this->owner->getRootFolder()->id,
        'owner_id' => $this->owner->id,
    ]);

    $share = Share::factory()->create([
        'shareable_id' => $parentFolder->id,
        'shareable_type' => $parentFolder->getMorphClass(),
        'shared_with_id' => $this->sharedWithUser->id,
        'permission' => SharePermissionType::READ,
    ]);

    $subfolder = Folder::factory()->create([
        'parent_id' => $parentFolder->id,
        'owner_id' => $this->owner->id,
    ]);

    expect($parentFolder->shares)->toHaveCount(1);
    expect($subfolder->shares)->toHaveCount(1);

    CreateOrUpdateShares::run($subfolder, [], [], $this->owner, null, false);

    expect($parentFolder->shares)->toHaveCount(1);
    expect($subfolder->shares)->toHaveCount(1);
});
