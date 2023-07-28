<?php

use App\Models\Folder;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('should store a file for a rootFolder', function () {
    Storage::fake();
    $folderOwner = User::factory()->create();
    $rootFolder = Folder::factory()->for($folderOwner, 'owner')->create([
        'parent_id' => null,
    ]);

    $this->actingAs($folderOwner)
        ->post(route('folders.files.store', $rootFolder), [
            'file' => UploadedFile::fake()->create('test.pdf', 1024, 'application/pdf'),
        ])
        ->assertRedirect();

    expect($rootFolder->files->first())
        ->name->toBe('test.pdf')
        ->mime_type->toBe('application/pdf')
        ->extension->toBe('pdf')
        ->path->toContain('data-storage');

    Storage::assertExists($rootFolder->files->first()->path);
});

it('should store a file for a subFolder', function () {
    Storage::fake();
    $folderOwner = User::factory()->create();
    $rootFolder = Folder::factory()->for($folderOwner, 'owner')->create([
        'parent_id' => null,
    ]);
    $subFolder = Folder::factory()->for($folderOwner, 'owner')->create([
        'parent_id' => $rootFolder->id,
    ]);

    $this->actingAs($folderOwner)
        ->post(route('folders.files.store', $subFolder), [
            'file' => UploadedFile::fake()->create('test.pdf', 1024, 'application/pdf'),
        ])
        ->assertRedirect();

    expect($subFolder->files->first())
        ->name->toBe('test.pdf')
        ->mime_type->toBe('application/pdf')
        ->extension->toBe('pdf')
        ->path->toContain('data-storage');

    Storage::assertExists($subFolder->files->first()->path);
});
