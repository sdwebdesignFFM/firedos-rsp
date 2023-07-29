<?php

use App\Models\Conversation;
use App\Models\Enums\SharePermissionType;
use App\Models\File;
use App\Models\Folder;
use App\Models\ForumPost;
use App\Models\ForumThread;
use App\Models\Group;
use App\Models\Invitee;
use App\Models\Message;
use App\Models\Share;
use App\Models\User;

it('has many messages', function () {
    $user = User::factory()->create();
    $message = Message::factory()->create(['sender_id' => $user->id]);

    expect($user->messages)->toHaveCount(1);
    expect($user->messages->first()->id)->toEqual($message->id);
});

it('belongs to many conversations', function () {
    $user = User::factory()->create();
    $conversation = Conversation::factory()->create();

    $user->conversations()->attach($conversation);

    expect($user->conversations)->toHaveCount(1);
    expect($user->conversations->first()->id)->toEqual($conversation->id);
});

it('has many messages read', function () {
    $user = User::factory()->create();
    $message = Message::factory()->create(['sender_id' => $user->id]);

    expect($user->messageReads)->toHaveCount(1);
    expect($user->messageReads->first()->id)->toEqual($message->messageReads->first()->id);
});

it('has many posts', function () {
    $user = User::factory()->create();
    $post = ForumPost::factory()->create(['user_id' => $user->id]);

    expect($user->posts)->toHaveCount(1);
    expect($user->posts->first()->id)->toEqual($post->id);
});

it('has many threads', function () {
    $user = User::factory()->create();
    $thread = ForumThread::factory()->create(['user_id' => $user->id]);

    expect($user->threads)->toHaveCount(1);
    expect($user->threads->first()->id)->toEqual($thread->id);
});

it('has many post likes', function () {
    $user = User::factory()->create();
    $post = ForumPost::factory()->create(['user_id' => $user->id]);

    $post->likes()->create(['user_id' => $user->id]);

    expect($user->likes)->toHaveCount(1);
    expect($user->likes->first()->id)->toEqual($post->likes->first()->id);
});

it('has one invitee', function () {
    $user = User::factory()->create();
    $invitee = $user->invitee()->create();

    expect($user->invitee)->toBeInstanceOf(Invitee::class);
    expect($user->invitee->id)->toEqual($invitee->id);
});

it('has many groups', function () {
    $user = User::factory()->hasAttached(Group::factory())->create();

    expect($user->groups)->toHaveCount(1);
    expect($user->groups->first())->toBeInstanceOf(Group::class);
});

it('has many owned folders', function () {
    $user = User::factory()->hasOwnedFolders(4)->create();

    expect($user->ownedFolders)->toHaveCount(4);
    expect($user->ownedFolders->first())->toBeInstanceOf(Folder::class);
});

it('has many owned files', function () {
    $user = User::factory()->has(File::factory(4), 'ownedFiles')->create();

    expect($user->ownedFiles)->toHaveCount(4);
    expect($user->ownedFiles->first())->toBeInstanceOf(File::class);
});

it('has many shares', function () {
    $user = User::factory()->hasShares(4)->create();

    expect($user->shares)->toHaveCount(4);
    expect($user->shares->first())->toBeInstanceOf(Share::class);
});

it('has many directly assigned shares', function () {
    $user = User::factory()->hasDirectlyAssignedShares(2)->create();
    $group = Group::factory()->hasAttached($user)->create();
    $files = File::factory(4)->create();

    $shares = Share::factory()->count(4)->sequence(
        ['group_id' => $group->id, 'file_id' => $files[0]->id],
        ['group_id' => $group->id, 'file_id' => $files[1]->id],
        ['group_id' => $group->id, 'file_id' => $files[2]->id],
        ['group_id' => $group->id, 'file_id' => $files[3]->id],
    )->create();

    // Only 2 shares are directly assigned, the other 4 are indirectly assigned
    expect($user->directlyAssignedShares)->toHaveCount(2);
    expect($user->directlyAssignedShares->first())->toBeInstanceOf(Share::class);
});

it('has many indirectly assigned shares through a group', function () {
    $user = User::factory()->hasDirectlyAssignedShares(4)->create();
    $group = Group::factory()->hasAttached($user)->create();
    $files = File::factory(4)->create();

    $shares = Share::factory()->count(2)->sequence(
        ['group_id' => $group->id, 'file_id' => $files[0]->id],
        ['group_id' => $group->id, 'file_id' => $files[1]->id],
        ['group_id' => $group->id, 'file_id' => $files[2]->id],
        ['group_id' => $group->id, 'file_id' => $files[3]->id],
    )->create();

    // Only 2 shares are indirectly assigned, the other 4 are directly assigned
    expect($user->indirectlyAssignedShares)->toHaveCount(2);
    expect($user->indirectlyAssignedShares->first())->toBeInstanceOf(Share::class);
});

it('has a collection of directly and indirectly assigned shares', function () {
    $user = User::factory()->hasDirectlyAssignedShares(2)->create();
    $group = Group::factory()->hasAttached($user)->create();
    $files = File::factory(4)->create();

    $shares = Share::factory()->count(4)->sequence(
        ['group_id' => $group->id, 'file_id' => $files[0]->id],
        ['group_id' => $group->id, 'file_id' => $files[1]->id],
        ['group_id' => $group->id, 'file_id' => $files[2]->id],
        ['group_id' => $group->id, 'file_id' => $files[3]->id],
    )->create();

    expect($user->getAllAssignedShares())->toHaveCount(6);
    expect($user->getAllAssignedShares()->first())->toBeInstanceOf(Share::class);
});

it('can check folder access', function () {
    $user = User::factory()->create();
    $ownFolder = Folder::factory()->create(['owner_id' => $user->id]);
    $unrelatedFolder = Folder::factory()->create();

    $directlyAssignedFolder = Folder::factory()->create();
    $share = Share::factory()->create([
        'shared_with_id' => $user->id,
        'folder_id' => $directlyAssignedFolder->id,
    ]);

    $indirectlyAssignedFolder = Folder::factory()->create();
    $group = Group::factory()->hasAttached($user)->create();
    $groupShare = Share::factory()->create([
        'group_id' => $group->id,
        'folder_id' => $indirectlyAssignedFolder->id,
    ]);

    expect($user->canAccessFolder($ownFolder))->toBeTrue();
    expect($user->canAccessFolder($unrelatedFolder))->toBeFalse();
    expect($user->canAccessFolder($directlyAssignedFolder))->toBeTrue();
    expect($user->canAccessFolder($indirectlyAssignedFolder))->toBeTrue();
});

it('can check folder write permission', function () {
    $user = User::factory()->create();
    $ownFolder = Folder::factory()->create(['owner_id' => $user->id]);
    $unrelatedFolder = Folder::factory()->create();

    $directlyAssignedFolderWithReadPermission = Folder::factory()->create();
    Share::factory()->create([
        'shared_with_id' => $user->id,
        'folder_id' => $directlyAssignedFolderWithReadPermission->id,
        'permission' => SharePermissionType::READ,
    ]);

    $directlyAssignedFolderWithWritePermission = Folder::factory()->create();
    Share::factory()->create([
        'shared_with_id' => $user->id,
        'folder_id' => $directlyAssignedFolderWithWritePermission->id,
        'permission' => SharePermissionType::WRITE,
    ]);

    $indirectlyAssignedFolderWithReadPermission = Folder::factory()->create();
    $group = Group::factory()->hasAttached($user)->create();
    Share::factory()->create([
        'group_id' => $group->id,
        'folder_id' => $indirectlyAssignedFolderWithReadPermission->id,
        'permission' => SharePermissionType::READ,
    ]);

    $indirectlyAssignedFolderWithWritePermission = Folder::factory()->create();
    $group = Group::factory()->hasAttached($user)->create();
    Share::factory()->create([
        'group_id' => $group->id,
        'folder_id' => $indirectlyAssignedFolderWithWritePermission->id,
        'permission' => SharePermissionType::WRITE,
    ]);

    expect($user->canWriteFolder($ownFolder))->toBeTrue();
    expect($user->canWriteFolder($unrelatedFolder))->toBeFalse();
    expect($user->canWriteFolder($directlyAssignedFolderWithReadPermission))->toBeFalse();
    expect($user->canWriteFolder($directlyAssignedFolderWithWritePermission))->toBeTrue();
    expect($user->canWriteFolder($indirectlyAssignedFolderWithReadPermission))->toBeFalse();
    expect($user->canWriteFolder($indirectlyAssignedFolderWithWritePermission))->toBeTrue();
});

it('can check folder delete permission', function () {
    $user = User::factory()->create();
    $ownFolder = Folder::factory()->create(['owner_id' => $user->id]);
    $unrelatedFolder = Folder::factory()->create();

    $directlyAssignedFolderWithReadPermission = Folder::factory()->create();
    Share::factory()->create([
        'shared_with_id' => $user->id,
        'folder_id' => $directlyAssignedFolderWithReadPermission->id,
        'permission' => SharePermissionType::READ,
    ]);

    $directlyAssignedFolderWithDeletePermission = Folder::factory()->create();
    Share::factory()->create([
        'shared_with_id' => $user->id,
        'folder_id' => $directlyAssignedFolderWithDeletePermission->id,
        'permission' => SharePermissionType::DELETE,
    ]);

    $indirectlyAssignedFolderWithReadPermission = Folder::factory()->create();
    $group = Group::factory()->hasAttached($user)->create();
    Share::factory()->create([
        'group_id' => $group->id,
        'folder_id' => $indirectlyAssignedFolderWithReadPermission->id,
        'permission' => SharePermissionType::READ,
    ]);

    $indirectlyAssignedFolderWithDeletePermission = Folder::factory()->create();
    $group = Group::factory()->hasAttached($user)->create();
    Share::factory()->create([
        'group_id' => $group->id,
        'folder_id' => $indirectlyAssignedFolderWithDeletePermission->id,
        'permission' => SharePermissionType::DELETE,
    ]);

    expect($user->canDeleteFolder($ownFolder))->toBeTrue();
    expect($user->canDeleteFolder($unrelatedFolder))->toBeFalse();
    expect($user->canDeleteFolder($directlyAssignedFolderWithReadPermission))->toBeFalse();
    expect($user->canDeleteFolder($directlyAssignedFolderWithDeletePermission))->toBeTrue();
    expect($user->canDeleteFolder($indirectlyAssignedFolderWithReadPermission))->toBeFalse();
    expect($user->canDeleteFolder($indirectlyAssignedFolderWithDeletePermission))->toBeTrue();
});

it('can check file write permission', function () {
    $user = User::factory()->create();
    $ownFile = File::factory()->create(['owner_id' => $user->id]);
    $unrelatedFile = File::factory()->create();

    $directlyAssignedFileWithReadPermission = File::factory()->create();
    Share::factory()->create([
        'shared_with_id' => $user->id,
        'file_id' => $directlyAssignedFileWithReadPermission->id,
        'permission' => SharePermissionType::READ,
    ]);

    $directlyAssignedFileWithWritePermission = File::factory()->create();
    Share::factory()->create([
        'shared_with_id' => $user->id,
        'file_id' => $directlyAssignedFileWithWritePermission->id,
        'permission' => SharePermissionType::WRITE,
    ]);

    $indirectlyAssignedFileWithReadPermission = File::factory()->create();
    $group = Group::factory()->hasAttached($user)->create();
    Share::factory()->create([
        'group_id' => $group->id,
        'file_id' => $indirectlyAssignedFileWithReadPermission->id,
        'permission' => SharePermissionType::READ,
    ]);

    $indirectlyAssignedFileWithWritePermission = File::factory()->create();
    $group = Group::factory()->hasAttached($user)->create();
    Share::factory()->create([
        'group_id' => $group->id,
        'file_id' => $indirectlyAssignedFileWithWritePermission->id,
        'permission' => SharePermissionType::WRITE,
    ]);

    expect($user->canWriteFile($ownFile))->toBeTrue();
    expect($user->canWriteFile($unrelatedFile))->toBeFalse();
    expect($user->canWriteFile($directlyAssignedFileWithReadPermission))->toBeFalse();
    expect($user->canWriteFile($directlyAssignedFileWithWritePermission))->toBeTrue();
    expect($user->canWriteFile($indirectlyAssignedFileWithReadPermission))->toBeFalse();
    expect($user->canWriteFile($indirectlyAssignedFileWithWritePermission))->toBeTrue();
});

it('can check file delete permission', function () {
    $user = User::factory()->create();
    $ownFile = File::factory()->create(['owner_id' => $user->id]);
    $unrelatedFile = File::factory()->create();

    $directlyAssignedFileWithReadPermission = File::factory()->create();
    Share::factory()->create([
        'shared_with_id' => $user->id,
        'file_id' => $directlyAssignedFileWithReadPermission->id,
        'permission' => SharePermissionType::READ,
    ]);

    $directlyAssignedFileWithDeletePermission = File::factory()->create();
    Share::factory()->create([
        'shared_with_id' => $user->id,
        'file_id' => $directlyAssignedFileWithDeletePermission->id,
        'permission' => SharePermissionType::DELETE,
    ]);

    $indirectlyAssignedFileWithReadPermission = File::factory()->create();
    $group = Group::factory()->hasAttached($user)->create();
    Share::factory()->create([
        'group_id' => $group->id,
        'file_id' => $indirectlyAssignedFileWithReadPermission->id,
        'permission' => SharePermissionType::READ,
    ]);

    $indirectlyAssignedFileWithDeletePermission = File::factory()->create();
    $group = Group::factory()->hasAttached($user)->create();
    Share::factory()->create([
        'group_id' => $group->id,
        'file_id' => $indirectlyAssignedFileWithDeletePermission->id,
        'permission' => SharePermissionType::DELETE,
    ]);

    expect($user->canDeleteFile($ownFile))->toBeTrue();
    expect($user->canDeleteFile($unrelatedFile))->toBeFalse();
    expect($user->canDeleteFile($directlyAssignedFileWithReadPermission))->toBeFalse();
    expect($user->canDeleteFile($directlyAssignedFileWithDeletePermission))->toBeTrue();
    expect($user->canDeleteFile($indirectlyAssignedFileWithReadPermission))->toBeFalse();
    expect($user->canDeleteFile($indirectlyAssignedFileWithDeletePermission))->toBeTrue();
});
