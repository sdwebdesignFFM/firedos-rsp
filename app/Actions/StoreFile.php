<?php

namespace App\Actions;

use App\Models\File as FileModel;
use App\Models\Folder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Lorisleiva\Actions\Concerns\AsAction;

class StoreFile
{
    use AsAction;

    public function handle(string $filePath, Folder $folder = null): FileModel
    {
        $fileName = basename($filePath);
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
        $destination = 'data-storage/' . sha1(uniqid()) . '.' . $fileExtension;

        Storage::move($filePath, $destination);

        return $folder
            ? $this->createFileWithinFolder($folder, $destination, $fileName)
            : $this->createRootFile($destination, $fileName);
    }

    private function createRootFile(string $path, string $fileName)
    {
        return FileModel::query()->create([
            'owner_id' => auth()->id(),
            'name' => $fileName,
            'mime_type' => Storage::mimeType($path),
            'extension' => pathinfo($fileName, PATHINFO_EXTENSION),
            'size' => Storage::size($path),
            'path' => $path,
        ]);
    }

    private function createFileWithinFolder(Folder $folder, string $path, string $fileName)
    {
        $file = $folder->files()->create([
            'owner_id' => auth()->id(),
            'name' => $fileName,
            'mime_type' => Storage::mimeType($path),
            'extension' => pathinfo($fileName, PATHINFO_EXTENSION),
            'size' => Storage::size($path),
            'path' => $path,
        ]);

        return $file;
    }
}
