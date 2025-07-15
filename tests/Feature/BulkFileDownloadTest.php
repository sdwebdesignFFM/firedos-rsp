<?php

use App\Models\File;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use function Pest\Laravel\{actingAs, post};

beforeEach(function () {
    Storage::fake('do');
    Storage::fake('local');

    $this->admin = createAdmin();
});

it('requires authentication', function () {
    post(route('files.bulk-download'), [
        'file_ids' => ['123']
    ])->assertRedirect(route('login'));
});

it('validates file_ids are required', function () {
    actingAs($this->admin)
        ->post(route('files.bulk-download'), [])
        ->assertSessionHasErrors('file_ids');
});

it('validates file_ids must be array', function () {
    actingAs($this->admin)
        ->post(route('files.bulk-download'), [
            'file_ids' => 'not-an-array'
        ])
        ->assertSessionHasErrors('file_ids');
});

it('validates file_ids must exist', function () {
    actingAs($this->admin)
        ->post(route('files.bulk-download'), [
            'file_ids' => ['non-existent-id']
        ])
        ->assertSessionHasErrors('file_ids.0');
});

it('prevents downloading files without permission', function () {
    $otherUser = createStaff();
    $file = File::factory()->create([
        'folder_id' => $this->admin->getRootFolder()->id,
        'owner_id' => $otherUser->id,
        'name' => 'secret.txt'
    ]);

    actingAs($this->admin)
        ->post(route('files.bulk-download'), [
            'file_ids' => [$file->id]
        ])
        ->assertForbidden();
});

it('prevents downloading files exceeding size limit', function () {
    // Create files with large sizes
    $files = File::factory(3)->create([
        'folder_id' => $this->admin->getRootFolder()->id,
        'owner_id' => $this->admin->id,
        'size' => 200 * 1024 * 1024 // 200MB each
    ]);

    foreach ($files as $file) {
        Storage::disk('do')->put($file->path, 'content');
    }

    actingAs($this->admin)
        ->post(route('files.bulk-download'), [
            'file_ids' => $files->pluck('id')->toArray()
        ])
        ->assertStatus(413);
});

it('allows owner to download their files', function () {
    $files = File::factory(3)->create([
        'folder_id' => $this->admin->getRootFolder()->id,
        'owner_id' => $this->admin->id,
        'size' => 1024
    ]);

    foreach ($files as $file) {
        Storage::disk('do')->put($file->path, "Content of {$file->name}");
    }

    actingAs($this->admin)
        ->post(route('files.bulk-download'), [
            'file_ids' => $files->pluck('id')->toArray()
        ])
        ->assertOk()
        ->assertHeader('content-disposition', 'attachment; filename=files_' . now()->format('Y-m-d_His') . '.zip');
});

it('handles missing files gracefully', function () {
    $file1 = File::factory()->create([
        'folder_id' => $this->admin->getRootFolder()->id,
        'owner_id' => $this->admin->id,
        'name' => 'exists.txt'
    ]);

    $file2 = File::factory()->create([
        'folder_id' => $this->admin->getRootFolder()->id,
        'owner_id' => $this->admin->id,
        'name' => 'missing.txt'
    ]);

    // Only create file1 in storage
    Storage::disk('do')->put($file1->path, 'Content');

    actingAs($this->admin)
        ->post(route('files.bulk-download'), [
            'file_ids' => [$file1->id, $file2->id]
        ])
        ->assertOk();
});

it('enforces maximum file count', function () {
    $fileIds = array_fill(0, 101, 'dummy-id');

    actingAs($this->admin)
        ->post(route('files.bulk-download'), [
            'file_ids' => $fileIds
        ])
        ->assertSessionHasErrors('file_ids.0');
});
