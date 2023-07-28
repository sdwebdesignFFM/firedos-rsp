<?php

namespace App\Actions;

use App\Models\File;
use App\Models\Folder;
use Illuminate\Http\UploadedFile;
use Lorisleiva\Actions\Concerns\AsAction;

class StoreFolderFile
{
    use AsAction;

    public function handle(UploadedFile $file, Folder $folder = null): File
    {
        $path = $file->store('data-storage');
        // TODO: Set permissions on the file for users.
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
        return $folder->files()->create([
            'owner_id' => auth()->id(),
            'name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'extension' => $file->getClientOriginalExtension(),
            'size' => $file->getSize(),
            'path' => $path,
        ]);
    }
}
