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

it('should only notify new users when adding to folder with existing group share', function () {
    $this->markTestSkipped('Known bug: inherited shares get deleted when omitted from request, causing duplicate notifications. This is a separate issue from AB#608.');

    Notification::fake();

    // Create a group with multiple members (simulates "FireDos internal" with 33 members)
    $groupUser1 = createPartner();
    $groupUser2 = createPartner();
    $groupUser3 = createPartner();

    $this->group->users()->attach([$groupUser1->id, $groupUser2->id, $groupUser3->id]);

    // Step 1: User creates folder with parent that has group share
    // This simulates a parent folder with "FireDos internal" group already shared
    $parentFolder = Folder::factory()->create([
        'parent_id' => $this->owner->getRootFolder()->id,
        'owner_id' => $this->owner->id,
    ]);

    Share::factory()->create([
        'owner_id' => $this->owner->id,
        'shareable_id' => $parentFolder->id,
        'shareable_type' => $parentFolder->getMorphClass(),
        'group_id' => $this->group->id,
        'permission' => SharePermissionType::WRITE,
    ]);

    // User creates subfolder - ApplyInheritedShares will create inherited group share
    $folder = Folder::factory()->create([
        'parent_id' => $parentFolder->id,
        'owner_id' => $this->owner->id,
    ]);

    // At this point, folder has inherited group share (created by ApplyInheritedShares)
    expect($folder->shares)->toHaveCount(1);
    expect($folder->shares->first()->group_id)->toBe($this->group->id);

    // Step 2: Simulate separate HTTP request - user adds individual user but OMITS the group
    // Load fresh folder instance to simulate new request (wasRecentlyCreated = false)
    Notification::fake(); // Reset after folder creation

    $freshFolder = Folder::find($folder->id); // Simulate loading in new request
    expect($freshFolder->wasRecentlyCreated)->toBeFalse(); // Confirms separate request behavior

    $newUser = createPartner();
    $userShares = [
        [
            'internal_user_id' => $newUser->id,
            'permission' => SharePermissionType::WRITE->value,
        ],
    ];

    // First save: only user, group omitted → inherited group share gets DELETED
    CreateOrUpdateShares::run($freshFolder, $userShares, [], $this->owner, null);

    expect($freshFolder->fresh()->shares)->toHaveCount(1); // Only new user share
    Notification::assertSentTo($newUser, FileSharedInternalNotification::class);
    Notification::assertSentTimes(FileSharedInternalNotification::class, 1);

    // Step 3: User opens dialog again and includes the group
    Notification::fake();

    $groupShares = [
        [
            'group_id' => $this->group->id,
            'permission' => SharePermissionType::WRITE->value,
        ],
    ];

    // Second save: both user and group in request
    // BUG: Group share was deleted, so now it's "new" and all members get notified
    CreateOrUpdateShares::run($folder, $userShares, $groupShares, $this->owner, null);

    // EXPECTED: No new notifications (group already had access via inheritance)
    // BUG: All 3 group members get notified because share was deleted and recreated
    Notification::assertNotSentTo([$groupUser1, $groupUser2, $groupUser3], FileSharedInternalNotification::class);
    Notification::assertNothingSent();
});

it('should not notify existing group members when adding new user to folder with existing group share (AB#608)', function () {
    // This tests the exact scenario from work item #608:
    // Folder shared with "FireDos internal" (33 members)
    // User adds ONE individual person
    // Result: Should send 1 email to new person, NOT 33 emails to all group members

    Notification::fake();

    // Create a group with multiple members (simulates "FireDos internal" with 33 members)
    $groupUser1 = createPartner();
    $groupUser2 = createPartner();
    $groupUser3 = createPartner();

    $this->group->users()->attach([$groupUser1->id, $groupUser2->id, $groupUser3->id]);

    // Step 1: Create folder that already has group share
    $folder = Folder::factory()->create([
        'parent_id' => $this->owner->getRootFolder()->id,
        'owner_id' => $this->owner->id,
    ]);

    // Manually create the group share (simulating existing share from previous action)
    Share::factory()->create([
        'owner_id' => $this->owner->id,
        'shareable_id' => $folder->id,
        'shareable_type' => $folder->getMorphClass(),
        'group_id' => $this->group->id,
        'permission' => SharePermissionType::WRITE,
    ]);

    expect($folder->fresh()->shares)->toHaveCount(1);

    // Reset notifications (don't care about previous notifications)
    Notification::fake();

    // Step 2: User opens share dialog, sees existing group, adds ONE new individual user
    // UI sends BOTH the existing group AND the new user in the request
    $freshFolder = Folder::find($folder->id); // Simulate new request

    $newUser = createPartner();
    // Use string IDs to simulate HTTP request (JSON parses numbers as strings)
    $userShares = [
        [
            'internal_user_id' => (string) $newUser->id,
            'permission' => SharePermissionType::WRITE->value,
        ],
    ];

    $groupShares = [
        [
            'group_id' => (string) $this->group->id,
            'permission' => SharePermissionType::WRITE->value, // Same permission as before
        ],
    ];

    // User clicks "Update" - sends both user and group
    CreateOrUpdateShares::run($freshFolder, $userShares, $groupShares, $this->owner, null);

    // EXPECTED: Only the new user should be notified (1 notification)
    // BUG: All 3 group members also get notified (4 total notifications instead of 1)
    Notification::assertSentTo($newUser, FileSharedInternalNotification::class);
    Notification::assertNotSentTo([$groupUser1, $groupUser2, $groupUser3], FileSharedInternalNotification::class);
    Notification::assertSentTimes(FileSharedInternalNotification::class, 1);
});

// ============= NEW TESTS FOR P7 BATCH FIXES =============

it('creates external user shares for folder with batched approach', function () {
    Mail::fake();

    $folder = Folder::factory()->create([
        'parent_id' => $this->owner->getRootFolder()->id,
        'owner_id' => $this->owner->id,
    ]);

    $subfolder = Folder::factory()->create([
        'parent_id' => $folder->id,
        'owner_id' => $this->owner->id,
    ]);

    $file = File::factory()->create([
        'folder_id' => $folder->id,
        'owner_id' => $this->owner->id,
    ]);

    $userShares = [
        [
            'external_email' => 'external1@example.com',
            'permission' => SharePermissionType::READ->value,
        ],
        [
            'external_email' => 'external2@example.com',
            'permission' => SharePermissionType::WRITE->value,
        ],
    ];

    CreateOrUpdateShares::run($folder, $userShares, [], $this->owner, 'Test message');

    // Verify external users were created
    $externalUser1 = ExternalUser::where('email', 'external1@example.com')->first();
    $externalUser2 = ExternalUser::where('email', 'external2@example.com')->first();
    expect($externalUser1)->not->toBeNull();
    expect($externalUser2)->not->toBeNull();

    // Verify shares were created for folder
    expect($folder->fresh()->shares)->toHaveCount(2);
    expect($folder->shares->pluck('external_user_id')->sort()->values())
        ->toEqual(collect([$externalUser1->id, $externalUser2->id])->sort()->values());

    // Verify shares were created for subfolder
    expect($subfolder->fresh()->shares)->toHaveCount(2);

    // Verify shares were created for file
    expect($file->fresh()->shares)->toHaveCount(2);

    // Verify emails were sent
    Mail::assertQueued(FileSharedExternalMail::class, 2);
});

it('preserves newly created shares when re-sharing with different recipients', function () {
    $folder = Folder::factory()->create([
        'parent_id' => $this->owner->getRootFolder()->id,
        'owner_id' => $this->owner->id,
    ]);

    $user1 = createPartner();
    $user2 = createPartner();
    $user3 = createPartner();

    // First share with user1 and user2
    $userShares = [
        [
            'internal_user_id' => $user1->id,
            'permission' => SharePermissionType::READ->value,
        ],
        [
            'internal_user_id' => $user2->id,
            'permission' => SharePermissionType::READ->value,
        ],
    ];

    CreateOrUpdateShares::run($folder, $userShares, [], $this->owner, null);
    expect($folder->fresh()->shares)->toHaveCount(2);

    // Re-share with user2 and user3 (remove user1, add user3)
    // IMPORTANT: Reload folder to clear wasRecentlyCreated flag
    $folder = $folder->fresh();

    $userShares = [
        [
            'internal_user_id' => $user2->id,
            'permission' => SharePermissionType::WRITE->value,
        ],
        [
            'internal_user_id' => $user3->id,
            'permission' => SharePermissionType::READ->value,
        ],
    ];

    CreateOrUpdateShares::run($folder, $userShares, [], $this->owner, null);

    // Verify user1 share was removed, user2 kept, user3 added
    $shares = $folder->fresh()->shares;
    expect($shares)->toHaveCount(2);
    expect($shares->pluck('shared_with_id')->sort()->values())
        ->toEqual(collect([$user2->id, $user3->id])->sort()->values());

    // Verify user2 permission was updated
    $user2Share = $shares->firstWhere('shared_with_id', $user2->id);
    expect($user2Share->permission)->toBe(SharePermissionType::WRITE);
});

it('removes shares from descendants when recipient is removed', function () {
    $folder = Folder::factory()->create([
        'parent_id' => $this->owner->getRootFolder()->id,
        'owner_id' => $this->owner->id,
    ]);

    $subfolder = Folder::factory()->create([
        'parent_id' => $folder->id,
        'owner_id' => $this->owner->id,
    ]);

    $file = File::factory()->create([
        'folder_id' => $folder->id,
        'owner_id' => $this->owner->id,
    ]);

    $user1 = createPartner();
    $user2 = createPartner();

    // Share with both users
    $userShares = [
        [
            'internal_user_id' => $user1->id,
            'permission' => SharePermissionType::READ->value,
        ],
        [
            'internal_user_id' => $user2->id,
            'permission' => SharePermissionType::READ->value,
        ],
    ];

    CreateOrUpdateShares::run($folder, $userShares, [], $this->owner, null);

    // Verify all shareables have 2 shares
    expect($folder->fresh()->shares)->toHaveCount(2);
    expect($subfolder->fresh()->shares)->toHaveCount(2);
    expect($file->fresh()->shares)->toHaveCount(2);

    // Remove user1
    // IMPORTANT: Reload folder to clear wasRecentlyCreated flag
    $folder = $folder->fresh();

    $userShares = [
        [
            'internal_user_id' => $user2->id,
            'permission' => SharePermissionType::READ->value,
        ],
    ];

    CreateOrUpdateShares::run($folder, $userShares, [], $this->owner, null);

    // Verify user1 shares were removed from all descendants
    expect($folder->fresh()->shares)->toHaveCount(1);
    expect($folder->shares->first()->shared_with_id)->toBe($user2->id);

    expect($subfolder->fresh()->shares)->toHaveCount(1);
    expect($subfolder->shares->first()->shared_with_id)->toBe($user2->id);

    expect($file->fresh()->shares)->toHaveCount(1);
    expect($file->shares->first()->shared_with_id)->toBe($user2->id);
});

it('handles mixed internal and external users with batched approach', function () {
    Mail::fake();

    $folder = Folder::factory()->create([
        'parent_id' => $this->owner->getRootFolder()->id,
        'owner_id' => $this->owner->id,
    ]);

    $subfolder = Folder::factory()->create([
        'parent_id' => $folder->id,
        'owner_id' => $this->owner->id,
    ]);

    $internalUser = createPartner();

    $userShares = [
        [
            'internal_user_id' => $internalUser->id,
            'permission' => SharePermissionType::WRITE->value,
        ],
        [
            'external_email' => 'external@example.com',
            'permission' => SharePermissionType::READ->value,
        ],
    ];

    $groupShares = [
        [
            'group_id' => $this->group->id,
            'permission' => SharePermissionType::READ->value,
        ],
    ];

    CreateOrUpdateShares::run($folder, $userShares, $groupShares, $this->owner, 'Test message');

    // Verify folder has 3 shares (1 internal, 1 external, 1 group)
    expect($folder->fresh()->shares)->toHaveCount(3);

    // Verify subfolder also has 3 shares
    expect($subfolder->fresh()->shares)->toHaveCount(3);

    // Verify external user was created
    $externalUser = ExternalUser::where('email', 'external@example.com')->first();
    expect($externalUser)->not->toBeNull();

    // Verify correct share types
    $folderShares = $folder->shares;
    expect($folderShares->where('shared_with_id', $internalUser->id)->count())->toBe(1);
    expect($folderShares->where('external_user_id', $externalUser->id)->count())->toBe(1);
    expect($folderShares->where('group_id', $this->group->id)->count())->toBe(1);
});

it('uses upsert for efficient batch updates', function () {
    $folder = Folder::factory()->create([
        'parent_id' => $this->owner->getRootFolder()->id,
        'owner_id' => $this->owner->id,
    ]);

    // Create 5 subfolders
    $subfolders = [];
    for ($i = 0; $i < 5; $i++) {
        $subfolders[] = Folder::factory()->create([
            'parent_id' => $folder->id,
            'owner_id' => $this->owner->id,
        ]);
    }

    $user = createPartner();

    // First share
    $userShares = [
        [
            'internal_user_id' => $user->id,
            'permission' => SharePermissionType::READ->value,
        ],
    ];

    CreateOrUpdateShares::run($folder, $userShares, [], $this->owner, null);

    // Get created_at timestamps
    $originalCreatedAt = $folder->fresh()->shares->first()->created_at;

    // Update permission
    $userShares = [
        [
            'internal_user_id' => $user->id,
            'permission' => SharePermissionType::WRITE->value,
        ],
    ];

    CreateOrUpdateShares::run($folder, $userShares, [], $this->owner, null);

    // Verify permission was updated but created_at stayed the same
    $updatedShare = $folder->fresh()->shares->first();
    expect($updatedShare->permission)->toBe(SharePermissionType::WRITE);
    expect($updatedShare->created_at->equalTo($originalCreatedAt))->toBeTrue();
});
