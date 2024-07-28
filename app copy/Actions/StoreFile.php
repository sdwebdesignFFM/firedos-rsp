<?php

namespace App\Actions;

use App\Models\File;
use App\Models\Folder;
use Illuminate\Http\UploadedFile;
use Lorisleiva\Actions\Concerns\AsAction;

class StoreFile
{
    use AsAction;

    public function handle(UploadedFile $file, Folder $folder = null): File
    {
        $path = $file->store('data-storage');
        // TODO: inherit shares and permission from parent folder
        // e.g. inherit from parent folder or set explicitly.
        if (!$folder) {
            return $this->createRootFile($file, $path);
        }

        return $this->createFileWithinFolder($file, $folder, $path);
    }

    private function createRootFile(UploadedFile $file, string $path)
    {
        return File::create([
            'owner_id' => auth()->id(),
            'name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'extension' => $file->getClientOriginalExtension(),
            'size' => $file->getSize(),
            'path' => $path,
        ]);
    }

    private function createFileWithinFolder(UploadedFile $file, Folder $folder, string $path)
    {
        $file = $folder->files()->create([
            'owner_id' => auth()->id(),
            'name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'extension' => $file->getClientOriginalExtension(),
            'size' => $file->getSize(),
            'path' => $path,
        ]);

        $this->inheritSharesAndPermissions($file, $folder);

        return $file;
    }

    private function inheritSharesAndPermissions(File $file, Folder $folder)
    {
        $folder->shares()->each(function ($share) use ($file) {
            $file->shares()->create([
                'owner_id' => $share->owner_id,
                'shared_with_id' => $share->shared_with_id,
                'group_id' => $share->group_id,
                'external_user_id' => $share->external_user_id,
                'permission' => $share->permission,
            ]);
        });
    }
}
