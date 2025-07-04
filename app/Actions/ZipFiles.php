<?php

namespace App\Actions;

use App\Models\File;
use Illuminate\Support\Facades\Storage;
use Lorisleiva\Actions\Concerns\AsAction;
use ZipArchive;

class ZipFiles
{
    use AsAction;

    public function handle(array $fileIds): string
    {
        $files = File::query()
            ->whereIn('id', $fileIds)
            ->get();

        if ($files->isEmpty()) {
            throw new \Exception('No files found to zip');
        }

        $zipName = 'bulk_download_' . now()->format('Y-m-d_H-i-s') . '.zip';
        $zipPath = $this->getZipPath($zipName);

        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE) !== TRUE) {
            throw new \Exception('Could not create zip file');
        }

        foreach ($files as $file) {
            if (Storage::disk('do')->exists($file->path)) {
                $fileContent = Storage::disk('do')->get($file->path);

                $zipFileName = $this->getUniqueFileName($zip, $file->name);

                $zip->addFromString($zipFileName, $fileContent);
            }
        }

        $zip->close();

        return $zipPath;
    }

    private function getZipPath(string $zipName): string
    {
        Storage::disk('local')->makeDirectory('temp');
        return Storage::disk('local')->path('temp/' . $zipName);
    }

    private function getUniqueFileName(ZipArchive $zip, string $fileName): string
    {
        $baseName = pathinfo($fileName, PATHINFO_FILENAME);
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        $counter = 1;
        $uniqueName = $fileName;

        while ($zip->locateName($uniqueName) !== false) {
            $uniqueName = $baseName . '_' . $counter . '.' . $extension;
            $counter++;
        }

        return $uniqueName;
    }
}
