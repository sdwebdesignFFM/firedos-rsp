<?php

use App\Actions\AssignFileToUser;
use App\Models\Enums\SharePermissionType;
use App\Models\File;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('should store a file to storage and create a file model', function () {
    Storage::fake();
    $uploadedFile = UploadedFile::fake()
        ->create('document.pdf', 1000, 'application/pdf');
    $path = Storage::putFileAs('data-storage', $uploadedFile, 'document.pdf');

    $this->actingAs(User::factory()->create());

    AssignFileToUser::run(
        fileName: $uploadedFile->getClientOriginalName(),
        path: config('filesystems.disks.do.root').$path,
    );

    Storage::assertExists('data-storage/'.$uploadedFile->getClientOriginalName());
    $this->assertDatabaseHas('files', [
        'name' => 'document.pdf',
        'mime_type' => 'application/pdf',
        'extension' => 'pdf',
        'path' => 'data-storage/'.$uploadedFile->getClientOriginalName(),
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
    $path = Storage::putFileAs('data-storage', $uploadedFile, 'document.pdf');

    $this->actingAs($anotherUser);

    AssignFileToUser::run(
        fileName: $uploadedFile->getClientOriginalName(),
        path: config('filesystems.disks.do.root').$path,
        folder: $sharedSubFolder,
    );

    Storage::assertExists('data-storage/'.$uploadedFile->getClientOriginalName());
    $this->assertDatabaseHas('files', [
        'name' => 'document.pdf',
        'mime_type' => 'application/pdf',
        'extension' => 'pdf',
        'path' => 'data-storage/'.$uploadedFile->getClientOriginalName(),
    ]);

    $this->assertDatabaseHas('shares', [
        'owner_id' => $share->owner_id,
        'shared_with_id' => $share->shared_with_id,
        'group_id' => $share->group_id,
        'shareable_id' => File::first()->id,
        'shareable_type' => 'file',
    ]);
});

it('should store a video file', function (string $extension, string $mimeType) {
    Storage::fake();
    $uploadedFile = UploadedFile::fake()
        ->create("video.{$extension}", 5000, $mimeType);
    $path = Storage::putFileAs('data-storage', $uploadedFile, "video.{$extension}");

    $this->actingAs(User::factory()->create());

    AssignFileToUser::run(
        fileName: $uploadedFile->getClientOriginalName(),
        path: config('filesystems.disks.do.root').$path,
    );

    Storage::assertExists('data-storage/'.$uploadedFile->getClientOriginalName());
    $this->assertDatabaseHas('files', [
        'name' => "video.{$extension}",
        'mime_type' => $mimeType,
        'extension' => $extension,
    ]);
})->with([
    'mp4' => ['mp4', 'video/mp4'],
    'mov' => ['mov', 'video/quicktime'],
    'webm' => ['webm', 'video/webm'],
    'avi' => ['avi', 'video/x-msvideo'],
]);
