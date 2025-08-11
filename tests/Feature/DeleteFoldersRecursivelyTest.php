<?php

use App\Actions\DeleteFoldersRecursively;
use App\Models\File;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

it('deletes a folder recursively', function () {
    $user = User::factory()->create();
    $folder = Folder::factory()->create([
        'parent_id' => $user->getRootFolder()->id,
    ]);

    $subFolder = Folder::factory()->create([
        'owner_id' => $user->id,
        'parent_id' => $folder->id,
    ]);
    $file = File::factory()->create([
        'owner_id' => $user->id,
        'folder_id' => $folder->id,
    ]);
    $subFile = File::factory()->create([
        'owner_id' => $user->id,
        'folder_id' => $subFolder->id,
    ]);

    expect(Folder::all())->toHaveCount(4);
    expect(File::all())->toHaveCount(2);

    Storage::fake('do');
    DeleteFoldersRecursively::run($folder);

    expect(Folder::all())->toHaveCount(2);
    expect(File::all())->toBeEmpty();
});
