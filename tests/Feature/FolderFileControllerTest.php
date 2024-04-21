<?php

use App\Models\Folder;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('should store a file for a subFolder', function () {
    Storage::fake();
    $folderOwner = User::factory()->create();

    $subFolder = Folder::factory()->for($folderOwner, 'owner')->create([
        'parent_id' => $folderOwner->getRootFolder()->id,
    ]);

    $this->actingAs($folderOwner)
        ->post(route('folders.files.store', $subFolder), [
            'files' => [UploadedFile::fake()->create('test.pdf', 1024, 'application/pdf')],
        ])
        ->assertRedirect();

    expect($subFolder->files->first())
        ->name->toBe('test.pdf')
        ->mime_type->toBe('application/pdf')
        ->extension->toBe('pdf')
        ->path->toContain('data-storage');

    Storage::assertExists($subFolder->files->first()->path);
});
