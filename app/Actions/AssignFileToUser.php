<?php

namespace App\Actions;

use App\Models\File;
use App\Models\Folder;
use Illuminate\Support\Facades\Storage;
use Lorisleiva\Actions\Concerns\AsAction;

class AssignFileToUser
{
    use AsAction;

    public function handle(string $fileName, string $path, ?Folder $folder = null): File
    {
        $path = substr($path, strlen(config('filesystems.disks.do.root')));

        return $folder
            ? $this->createFileWithinFolder($fileName, $folder, $path)
            : $this->createRootFile($fileName, $path);
    }

    private function createRootFile(string $fileName, string $path)
    {
        $file = File::query()->create([
            'owner_id' => auth()->id(),
            'name' => $fileName,
            'mime_type' => Storage::mimeType($path),
            'extension' => pathinfo($fileName, PATHINFO_EXTENSION),
            'size' => Storage::size($path),
            'path' => $path,
        ]);

        $file->createThumbnail();

        return $file;
    }

    private function createFileWithinFolder(string $fileName, Folder $folder, string $path)
    {
        $file = $folder->files()->create([
            'owner_id' => auth()->id(),
            'name' => $fileName,
            'mime_type' => Storage::mimeType($path),
            'extension' => pathinfo($fileName, PATHINFO_EXTENSION),
            'size' => Storage::size($path),
            'path' => $path,
        ]);

        $file->createThumbnail();

        return $file;
    }
}
