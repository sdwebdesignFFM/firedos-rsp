<?php

use App\Models\File;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('should store a file for a rootFolder', function () {
    Storage::fake();
    $fileOwner = User::factory()->create();

    $this->actingAs($fileOwner)
        ->post(route('files.store'), [
            'file' => UploadedFile::fake()->create('test.pdf', 1024, 'application/pdf'),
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
