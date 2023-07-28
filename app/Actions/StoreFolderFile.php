<?php

namespace App\Actions;

use App\Models\File;
use App\Models\Folder;
use Illuminate\Http\UploadedFile;
use Lorisleiva\Actions\Concerns\AsAction;

class StoreFolderFile
{
    use AsAction;

    public function handle(UploadedFile $file, Folder $folder): File
    {
        $path = $file->store('data-storage');
        // TODO: Set permissions on the file for users.
        // e.g. inherit from parent folder or set explicitly.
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
