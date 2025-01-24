<?php

use App\Actions\AssignFileToUser;
use App\Models\Enums\SharePermissionType;
use App\Models\File;
use App\Models\Folder;
use App\Models\Share;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('should store a file to storage and create a file model', function () {
    Storage::fake();
    $uploadedFile = UploadedFile::fake()->create('document.pdf', 1000, 'application/pdf');

    $this->actingAs(User::factory()->create());

    AssignFileToUser::run($uploadedFile);

    Storage::assertExists('data-storage/' . $uploadedFile->hashName());
    $this->assertDatabaseHas('files', [
        'name' => 'document.pdf',
        'mime_type' => 'application/pdf',
        'extension' => 'pdf',
        'path' => 'data-storage/' . $uploadedFile->hashName(),
    ]);
});

it('should inherit the shares and permissions', function () {
    $user = User::factory()->create();

    $anotherUser = User::factory()->create();
    $sharedSubFolder = Folder::factory()->create([
        'parent_id' => $anotherUser->getRootFolder()->id,
    ]);
    $share = $sharedSubFolder->shares()->create([
        'shared_with_id' => $user->id,
        'permission' => SharePermissionType::READ,
    ]);



    Storage::fake();
    $uploadedFile = UploadedFile::fake()->create('document.pdf', 1000, 'application/pdf');

    $this->actingAs($anotherUser);

    AssignFileToUser::run($uploadedFile, $sharedSubFolder);

    Storage::assertExists('data-storage/' . $uploadedFile->hashName());
    $this->assertDatabaseHas('files', [
        'name' => 'document.pdf',
        'mime_type' => 'application/pdf',
        'extension' => 'pdf',
        'path' => 'data-storage/' . $uploadedFile->hashName(),
    ]);

    $this->assertDatabaseHas('shares', [
        'owner_id' => $share->owner_id,
        'shared_with_id' => $share->shared_with_id,
        'group_id' => $share->group_id,
        'shareable_id' => File::first()->id,
        'shareable_type' => 'file',
    ]);
});
