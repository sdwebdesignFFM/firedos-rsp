<?php

use App\Models\File;
use App\Models\Folder;
use App\Models\Group;
use App\Models\Organization;
use App\Models\Share;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;
use function Pest\Laravel\getJson;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->organization = Organization::factory()->create();
    $this->user = User::factory()->create([]);
});

it('returns file feed for authenticated user', function () {
    $otherUser = User::factory()->create();
    actingAs($this->user);

    // Create some files
    $folder = Folder::factory()->create([
        'owner_id' => $this->user->id,
        'parent_id' => $this->user->getRootFolder()->id,
    ]);

    $uploadedFile = File::factory()->create([
        'folder_id' => $folder->id,
        'owner_id' => $this->user->id,
        'updated_at' => now()->subHours(2),
    ]);

    // Create a shared file from another user
    $otherFolder = Folder::factory()->create([
        'owner_id' => $otherUser->id,
        'parent_id' => $otherUser->getRootFolder()->id,
    ]);

    $sharedFile = File::factory()->create([
        'folder_id' => $otherFolder->id,
        'owner_id' => $otherUser->id,
        'updated_at' => now()->subHours(5),
    ]);

    $share = Share::factory()->create([
        'shareable_id' => $sharedFile->id,
        'shareable_type' => 'file',
        'owner_id' => $otherUser->id,
        'shared_with_id' => $this->user->id,
        'updated_at' => now()->subHour(),
    ]);

    $response = get(route('files.feed'));

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'extension',
                    'mime_type',
                    'size',
                    'activity_type',
                    'activity_date',
                    'activity_date_formatted',
                    'folder',
                    'permissions',
                    'download_url',
                ],
            ],
            'meta' => [
                'has_more',
                'next_cursor',
            ],
        ]);

    // Should return both uploads and shares
    $data = $response->json('data');
    expect($data)->toHaveCount(2);

    // Check we have both activity types
    $activityTypes = collect($data)->pluck('activity_type')->toArray();
    expect($activityTypes)->toContain('upload');
    expect($activityTypes)->toContain('share');
});

it('filters files by activity type', function () {
    $otherUser = User::factory()->create();
    actingAs($this->user);

    $folder = Folder::factory()->create([
        'owner_id' => $this->user->id,
        'parent_id' => $this->user->getRootFolder()->id,
    ]);

    // Create uploaded files
    File::factory()->count(3)->create([
        'folder_id' => $folder->id,
        'owner_id' => $this->user->id,
    ]);

    // Create shared files from other user
    $otherFolder = Folder::factory()->create([
        'owner_id' => $otherUser->id,
        'parent_id' => $otherUser->getRootFolder()->id,
    ]);

    $sharedFiles = File::factory()->count(2)->create([
        'folder_id' => $otherFolder->id,
        'owner_id' => $otherUser->id,
    ]);

    foreach ($sharedFiles as $file) {
        Share::factory()->create([
            'shareable_id' => $file->id,
            'shareable_type' => 'file',
            'owner_id' => $otherUser->id,
            'shared_with_id' => $this->user->id,
        ]);
    }

    // Test filtering uploads only
    $response = get(route('files.feed', ['activity_type' => 'upload']));
    $response->assertOk();

    $data = $response->json('data');
    expect($data)->toHaveCount(3);
    expect($data)->each(function ($item) {
        $item->activity_type->toBe('upload');
    });

    // Test filtering shares only
    $response = get(route('files.feed', ['activity_type' => 'share']));
    $response->assertOk();

    $data = $response->json('data');
    expect($data)->toHaveCount(2);
    expect($data)->each(function ($item) {
        $item->activity_type->toBe('share');
    });
});

it('supports pagination with limit parameter', function () {
    actingAs($this->user);

    $folder = Folder::factory()->create([
        'owner_id' => $this->user->id,
        'parent_id' => $this->user->getRootFolder()->id,
    ]);

    // Create 15 files
    File::factory()->count(15)->create([
        'folder_id' => $folder->id,
        'owner_id' => $this->user->id,
    ]);

    // Request with limit
    $response = get(route('files.feed', ['limit' => 10]));

    $response->assertOk();
    expect($response->json('data'))->toHaveCount(10);
    expect($response->json('meta.has_more'))->toBeTrue();
    expect($response->json('meta.next_cursor'))->not->toBeNull();
});

it('supports cursor-based pagination', function () {
    actingAs($this->user);

    $folder = Folder::factory()->create([
        'owner_id' => $this->user->id,
        'parent_id' => $this->user->getRootFolder()->id,
    ]);

    // Create files with different timestamps
    $files = [];
    for ($i = 0; $i < 10; $i++) {
        $files[] = File::factory()->create([
            'folder_id' => $folder->id,
            'owner_id' => $this->user->id,
            'updated_at' => now()->subHours($i),
        ]);
    }

    // First request
    $response = get(route('files.feed', ['limit' => 5]));
    $response->assertOk();

    $firstBatch = $response->json('data');
    expect($firstBatch)->toHaveCount(5);

    $nextCursor = $response->json('meta.next_cursor');
    expect($nextCursor)->not->toBeNull();

    // Second request with cursor
    $cursorParam = is_array($nextCursor) ? http_build_query(['cursor' => $nextCursor]) : "cursor={$nextCursor}";
    $response = get(route('files.feed') . '?limit=5&' . $cursorParam);
    $response->assertOk();

    $secondBatch = $response->json('data');
    // We should get more files (cursor pagination is working)
    expect($secondBatch)->not->toBeEmpty();

    // Verify we got the meta information for pagination
    expect($response->json('meta'))->toHaveKey('has_more');
    expect($response->json('meta'))->toHaveKey('next_cursor');
});

it('includes actor information for shared files', function () {
    actingAs($this->user);

    $sharer = User::factory()->create([
        'name' => 'John Sharer',
    ]);

    $sharerFolder = Folder::factory()->create([
        'owner_id' => $sharer->id,
        'parent_id' => $sharer->getRootFolder()->id,
    ]);

    $sharedFile = File::factory()->create([
        'folder_id' => $sharerFolder->id,
        'owner_id' => $sharer->id,
    ]);

    Share::factory()->create([
        'shareable_id' => $sharedFile->id,
        'shareable_type' => 'file',
        'owner_id' => $sharer->id,
        'shared_with_id' => $this->user->id,
    ]);

    $response = get(route('files.feed'));

    $response->assertOk();

    $sharedItem = collect($response->json('data'))->firstWhere('activity_type', 'share');
    expect($sharedItem)->not->toBeNull();
    expect($sharedItem['actor']['name'])->toBe('John Sharer');
    expect($sharedItem['actor']['role'])->toBe('sharer');
});

it('includes folder information for files', function () {
    actingAs($this->user);

    $folder = Folder::factory()->create([
        'owner_id' => $this->user->id,
        'parent_id' => $this->user->getRootFolder()->id,
        'name' => 'Project Documents',
    ]);

    File::factory()->create([
        'folder_id' => $folder->id,
        'owner_id' => $this->user->id,
        'name' => 'report.pdf',
    ]);

    $response = get(route('files.feed'));

    $response->assertOk();

    $fileItem = $response->json('data.0');
    expect($fileItem['folder']['name'])->toBe('Project Documents');
    expect($fileItem['folder']['id'])->toBe($folder->id);
});

it('includes permission information for files', function () {
    actingAs($this->user);

    $folder = Folder::factory()->create([
        'owner_id' => $this->user->id,
        'parent_id' => $this->user->getRootFolder()->id,
    ]);

    File::factory()->create([
        'folder_id' => $folder->id,
        'owner_id' => $this->user->id,
    ]);

    $response = get(route('files.feed'));

    $response->assertOk();

    $permissions = $response->json('data.0.permissions');
    expect($permissions)->toHaveKeys(['can_download', 'can_share', 'can_delete', 'can_update']);
});

it('returns empty data when no files exist', function () {
    actingAs($this->user);

    $response = get(route('files.feed'));

    $response->assertOk()
        ->assertJsonPath('data', [])
        ->assertJsonPath('meta.has_more', false);
});

it('requires authentication', function () {
    // Don't act as any user
    $response = getJson(route('files.feed'));

    $response->assertUnauthorized();
});

it('only shows files from users organization', function () {
    actingAs($this->user);

    $otherOrganization = Organization::factory()->create();
    $otherUser = User::factory()->create([]);

    // Create files in other organization
    $otherFolder = Folder::factory()->create([
        'owner_id' => $otherUser->id,
        'parent_id' => $otherUser->getRootFolder()->id,
    ]);

    File::factory()->count(3)->create([
        'folder_id' => $otherFolder->id,
        'owner_id' => $otherUser->id,
    ]);

    // Create files in user's organization
    $userFolder = Folder::factory()->create([
        'owner_id' => $this->user->id,
        'parent_id' => $this->user->getRootFolder()->id,
    ]);

    File::factory()->count(2)->create([
        'folder_id' => $userFolder->id,
        'owner_id' => $this->user->id,
    ]);

    $response = get(route('files.feed'));

    $response->assertOk();
    expect($response->json('data'))->toHaveCount(2);
});

it('shows files shared by other users directly to current user', function () {
    $otherUser = User::factory()->create();
    actingAs($this->user);

    // Create folder owned by other user
    $otherUserFolder = Folder::factory()->create([
        'owner_id' => $otherUser->id,
        'parent_id' => $otherUser->getRootFolder()->id,
    ]);

    // Create file owned by other user
    $sharedFile = File::factory()->create([
        'folder_id' => $otherUserFolder->id,
        'owner_id' => $otherUser->id,
        'name' => 'shared-document.pdf',
    ]);

    // Other user shares file with current user
    Share::factory()->create([
        'shareable_id' => $sharedFile->id,
        'shareable_type' => 'file',
        'owner_id' => $otherUser->id,
        'shared_with_id' => $this->user->id,
        'updated_at' => now(),
    ]);

    $response = get(route('files.feed', ['activity_type' => 'share']));

    $response->assertOk();

    $data = $response->json('data');
    expect($data)->toHaveCount(1);
    expect($data[0]['name'])->toBe('shared-document.pdf');
    expect($data[0]['activity_type'])->toBe('share');
    expect($data[0]['actor']['id'])->toBe($otherUser->id);
    expect($data[0]['actor']['name'])->toBe($otherUser->name);
    expect($data[0]['actor']['role'])->toBe('sharer');
});

it('shows files shared by other users through groups', function () {
    $otherUser = User::factory()->create();
    actingAs($this->user);

    // Create a group and add current user to it
    $group = Group::factory()->create([
        'name' => 'Test Group',
    ]);

    $this->user->groups()->attach($group->id);

    // Create folder owned by other user
    $otherUserFolder = Folder::factory()->create([
        'owner_id' => $otherUser->id,
        'parent_id' => $otherUser->getRootFolder()->id,
    ]);

    // Create file owned by other user
    $groupSharedFile = File::factory()->create([
        'folder_id' => $otherUserFolder->id,
        'owner_id' => $otherUser->id,
        'name' => 'group-shared-document.xlsx',
    ]);

    // Other user shares file with the group
    Share::factory()->create([
        'shareable_id' => $groupSharedFile->id,
        'shareable_type' => 'file',
        'owner_id' => $otherUser->id,
        'group_id' => $group->id,
        'updated_at' => now(),
    ]);

    $response = get(route('files.feed', ['activity_type' => 'share']));

    $response->assertOk();

    $data = $response->json('data');
    expect($data)->toHaveCount(1);
    expect($data[0]['name'])->toBe('group-shared-document.xlsx');
    expect($data[0]['activity_type'])->toBe('share');
    expect($data[0]['actor']['id'])->toBe($otherUser->id);
    expect($data[0]['actor']['name'])->toBe($otherUser->name);
});

it('shows both owned files and files shared by others in all activity feed', function () {
    $otherUser = User::factory()->create();
    actingAs($this->user);

    // Create current user's own file
    $ownFolder = Folder::factory()->create([
        'owner_id' => $this->user->id,
        'parent_id' => $this->user->getRootFolder()->id,
    ]);

    File::factory()->create([
        'folder_id' => $ownFolder->id,
        'owner_id' => $this->user->id,
        'name' => 'my-file.txt',
        'created_at' => now()->subHours(2),
    ]);

    // Create other user's folder
    $otherUserFolder = Folder::factory()->create([
        'owner_id' => $otherUser->id,
        'parent_id' => $otherUser->getRootFolder()->id,
    ]);

    // Create file owned by other user and share it
    $sharedFile = File::factory()->create([
        'folder_id' => $otherUserFolder->id,
        'owner_id' => $otherUser->id,
        'name' => 'their-shared-file.doc',
    ]);

    Share::factory()->create([
        'shareable_id' => $sharedFile->id,
        'shareable_type' => 'file',
        'owner_id' => $otherUser->id,
        'shared_with_id' => $this->user->id,
        'updated_at' => now()->subHour(),
    ]);

    $response = get(route('files.feed'));

    $response->assertOk();

    $data = $response->json('data');
    expect($data)->toHaveCount(2);

    // Should be ordered by activity date (newest first)
    expect($data[0]['name'])->toBe('their-shared-file.doc');
    expect($data[0]['activity_type'])->toBe('share');

    expect($data[1]['name'])->toBe('my-file.txt');
    expect($data[1]['activity_type'])->toBe('upload');
});

it('does not show files shared by current user to others', function () {
    $otherUser = User::factory()->create();
    actingAs($this->user);

    // Create current user's folder and file
    $folder = Folder::factory()->create([
        'owner_id' => $this->user->id,
        'parent_id' => $this->user->getRootFolder()->id,
    ]);

    $file = File::factory()->create([
        'folder_id' => $folder->id,
        'owner_id' => $this->user->id,
        'name' => 'my-shared-file.pdf',
    ]);

    // Current user shares their file with other user
    Share::factory()->create([
        'shareable_id' => $file->id,
        'shareable_type' => 'file',
        'owner_id' => $this->user->id,
        'shared_with_id' => $otherUser->id,
        'updated_at' => now(),
    ]);

    $response = get(route('files.feed', ['activity_type' => 'share']));

    $response->assertOk();

    // Should not show files shared BY current user TO others
    $data = $response->json('data');
    expect($data)->toHaveCount(0);
});

it('correctly identifies sharer when multiple users share the same file', function () {
    $otherUser = User::factory()->create();
    $thirdUser = User::factory()->create(['name' => 'Third User']);
    actingAs($this->user);

    // Create file owned by third user
    $thirdUserFolder = Folder::factory()->create([
        'owner_id' => $thirdUser->id,
        'parent_id' => $thirdUser->getRootFolder()->id,
    ]);

    $file = File::factory()->create([
        'folder_id' => $thirdUserFolder->id,
        'owner_id' => $thirdUser->id,
        'name' => 'multi-shared.pdf',
    ]);

    // Other user shares the file with current user
    Share::factory()->create([
        'shareable_id' => $file->id,
        'shareable_type' => 'file',
        'owner_id' => $otherUser->id,
        'shared_with_id' => $this->user->id,
        'updated_at' => now(),
    ]);

    $response = get(route('files.feed', ['activity_type' => 'share']));

    $response->assertOk();

    $data = $response->json('data');
    expect($data)->toHaveCount(1);
    expect($data[0]['actor']['id'])->toBe($otherUser->id);
    expect($data[0]['actor']['name'])->toBe($otherUser->name);
    expect($data[0]['actor']['role'])->toBe('sharer');
});
