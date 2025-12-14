<?php

use App\Models\Enums\SharePermissionType;
use App\Models\Folder;
use App\Models\Group;
use App\Models\User;
use App\Notifications\DeleteRightsRequestNotification;
use Illuminate\Support\Facades\Notification;

use function Pest\Laravel\actingAs;

it('can request delete rights for a folder', function () {
    Notification::fake();

    $owner = User::factory()->create();
    $user = User::factory()->create();

    $folder = Folder::factory()->create([
        'owner_id' => $owner->id,
        'parent_id' => $owner->getRootFolder()->id,
    ]);

    $folder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::WRITE,
    ]);

    actingAs($user)
        ->post(route('folders.request-delete-rights', $folder))
        ->assertRedirect();

    Notification::assertSentTo($owner, DeleteRightsRequestNotification::class);
});

it('sends notification to all users with delete rights', function () {
    Notification::fake();

    $owner = User::factory()->create();
    $userWithDeleteRights = User::factory()->create();
    $requester = User::factory()->create();

    $folder = Folder::factory()->create([
        'owner_id' => $owner->id,
        'parent_id' => $owner->getRootFolder()->id,
    ]);

    $folder->shares()->create([
        'shared_with_id' => $userWithDeleteRights->id,
        'permission' => SharePermissionType::DELETE,
    ]);

    $folder->shares()->create([
        'shared_with_id' => $requester->id,
        'permission' => SharePermissionType::WRITE,
    ]);

    actingAs($requester)
        ->post(route('folders.request-delete-rights', $folder))
        ->assertRedirect();

    Notification::assertSentTo($owner, DeleteRightsRequestNotification::class);
    Notification::assertSentTo($userWithDeleteRights, DeleteRightsRequestNotification::class);
    Notification::assertNotSentTo($requester, DeleteRightsRequestNotification::class);
});

it('sends notification to group members with delete rights', function () {
    Notification::fake();

    $owner = User::factory()->create();
    $groupMember = User::factory()->create();
    $requester = User::factory()->create();

    $folder = Folder::factory()->create([
        'owner_id' => $owner->id,
        'parent_id' => $owner->getRootFolder()->id,
    ]);

    $group = Group::factory()->hasAttached($groupMember)->create();
    $folder->shares()->create([
        'group_id' => $group->id,
        'permission' => SharePermissionType::DELETE,
    ]);

    $folder->shares()->create([
        'shared_with_id' => $requester->id,
        'permission' => SharePermissionType::READ,
    ]);

    actingAs($requester)
        ->post(route('folders.request-delete-rights', $folder))
        ->assertRedirect();

    Notification::assertSentTo($owner, DeleteRightsRequestNotification::class);
    Notification::assertSentTo($groupMember, DeleteRightsRequestNotification::class);
});

it('cannot request delete rights if user already has delete permission', function () {
    Notification::fake();

    $owner = User::factory()->create();
    $user = User::factory()->create();

    $folder = Folder::factory()->create([
        'owner_id' => $owner->id,
        'parent_id' => $owner->getRootFolder()->id,
    ]);

    $folder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::DELETE,
    ]);

    actingAs($user)
        ->post(route('folders.request-delete-rights', $folder))
        ->assertForbidden();

    Notification::assertNothingSent();
});

it('cannot request delete rights for a folder user cannot access', function () {
    Notification::fake();

    $owner = User::factory()->create();
    $user = User::factory()->create();

    $folder = Folder::factory()->create([
        'owner_id' => $owner->id,
        'parent_id' => $owner->getRootFolder()->id,
    ]);

    actingAs($user)
        ->post(route('folders.request-delete-rights', $folder))
        ->assertForbidden();

    Notification::assertNothingSent();
});

it('owner cannot request delete rights for their own folder', function () {
    Notification::fake();

    $owner = User::factory()->create();

    $folder = Folder::factory()->create([
        'owner_id' => $owner->id,
        'parent_id' => $owner->getRootFolder()->id,
    ]);

    actingAs($owner)
        ->post(route('folders.request-delete-rights', $folder))
        ->assertForbidden();

    Notification::assertNothingSent();
});
