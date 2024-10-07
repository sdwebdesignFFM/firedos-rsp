<?php

use App\Models\File;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;

it('should store a file for a rootFolder', function () {
    Storage::fake();
    $fileOwner = User::factory()->create();

    $this->actingAs($fileOwner)
        ->post(route('files.store'), [
            'files' => [UploadedFile::fake()->create('test.pdf', 1024, 'application/pdf')],
        ])
        ->assertRedirect();

    $file = File::first();
    expect($file)
        ->name->toBe('test.pdf')
        ->mime_type->toBe('application/pdf')
        ->extension->toBe('pdf')
        ->path->toContain('data-storage');

    Storage::assertExists($file->path);
});

it('should update a file by name and folder_id', function () {
    $fileOwner = User::factory()->create();

    $folder = Folder::factory()->create([
        'owner_id' => $fileOwner->id,
        'parent_id' => $fileOwner->getRootFolder()->id,
    ]);

    $file = File::factory()->create([
        'owner_id' => $fileOwner->id,
        'name' => 'test.pdf',
        'mime_type' => 'application/pdf',
        'extension' => 'pdf',
        'path' => 'data-storage/test.pdf',
    ]);

    $this->actingAs($fileOwner)
        ->put(route('files.update', $file), [
            'name' => 'test2',
            'folderId' => $folder->id,
        ])
        ->assertRedirect();

    expect($file->fresh())
        ->name->toBe('test2.pdf')
        ->folder_id->toBe($folder->id)
        ->mime_type->toBe('application/pdf')
        ->extension->toBe('pdf')
        ->path->toContain('data-storage');
});

it('should update a file by name and append the extension if necessary', function () {
    $fileOwner = User::factory()->create();

    $folder = Folder::factory()->create([
        'owner_id' => $fileOwner->id,
        'parent_id' => $fileOwner->getRootFolder()->id,
    ]);

    $file = File::factory()->create([
        'owner_id' => $fileOwner->id,
        'name' => 'test.pdf',
        'mime_type' => 'application/pdf',
        'extension' => 'pdf',
        'path' => 'data-storage/test.pdf',
    ]);

    $this->actingAs($fileOwner)
        ->put(route('files.update', $file), [
            'name' => 'test2.pdf',
            'folderId' => $folder->id,
        ])
        ->assertRedirect();

    expect($file->fresh())
        ->name->toBe('test2.pdf');

    $this->actingAs($fileOwner)
        ->put(route('files.update', $file), [
            'name' => 'test2',
            'folderId' => $folder->id,
        ])
        ->assertRedirect();

    expect($file->fresh())
        ->name->toBe('test2.pdf');
});

it('should delete a file and its shares', function () {
    Storage::fake();
    $fileOwner = User::factory()->create();
    $uploadedFile = UploadedFile::fake()->create('test.pdf', 1024, 'application/pdf');
    $file = File::factory()->create([
        'owner_id' => $fileOwner->id,
        'name' => 'test.pdf',
        'mime_type' => 'application/pdf',
        'extension' => 'pdf',
        'path' => $uploadedFile->store('data-storage'),
    ]);

    Storage::assertExists($file->path);

    $this->actingAs($fileOwner)
        ->delete(route('files.destroy', $file))
        ->assertRedirect();

    expect($file->shares)->toHaveCount(0);
    expect($file->fresh())->toBeNull();
    Storage::assertMissing($file->path);
});

it('cannot be updated if it is a onedrive file', function () {
    $fileOwner = User::factory()->create();

    $folder = Folder::factory()->create([
        'owner_id' => $fileOwner->id,
        'parent_id' => $fileOwner->getRootFolder()->id,
    ]);

    $file = File::factory()->create([
        'owner_id' => $fileOwner->id,
        'name' => 'test.pdf',
        'mime_type' => 'application/pdf',
        'extension' => 'pdf',
        'path' => 'data-storage/test.pdf',
        'onedrive_id' => '123',
    ]);

    actingAs($fileOwner)
        ->put(route('files.update', $file), [
            'name' => 'test2',
            'folderId' => $folder->id,
        ])
        ->assertForbidden();

    expect($file->fresh())
        ->name->not()->toBe('test2.pdf');
});

it('cannot be deleted if it is a onedrive file', function () {
    $fileOwner = User::factory()->create();
    $uploadedFile = UploadedFile::fake()->create('test.pdf', 1024, 'application/pdf');
    $file = File::factory()->create([
        'owner_id' => $fileOwner->id,
        'name' => 'test.pdf',
        'mime_type' => 'application/pdf',
        'extension' => 'pdf',
        'path' => $uploadedFile->store('data-storage'),
        'onedrive_id' => '123',
    ]);

    Storage::assertExists($file->path);

    $this->actingAs($fileOwner)
        ->delete(route('files.destroy', $file))
        ->assertForbidden();
});
