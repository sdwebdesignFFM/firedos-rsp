<?php

namespace App\Actions;

use App\Models\File;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Lorisleiva\Actions\Concerns\AsAction;
use ZipArchive;

class ZipFiles
{
    use AsAction;

    public function handle($filesOrIds): string
    {
        $files = $filesOrIds instanceof Collection
            ? $filesOrIds
            : File::whereIn('id', $filesOrIds)->get();

        if ($files->isEmpty()) {
            throw new \Exception('No files found to zip');
        }

        $zipName = 'bulk_download_' . now()->format('Y-m-d_H-i-s') . '_' . uniqid() . '.zip';
        $zipPath = $this->getZipPath($zipName);

        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
            throw new \Exception('Could not create zip file');
        }

        $addedFiles = 0;
        $errors = [];

        foreach ($files as $file) {
            try {
                if (Storage::disk('do')->exists($file->path)) {
                    $fileContent = Storage::disk('do')->get($file->path);

                    if ($fileContent === false) {
                        $errors[] = "Could not read file: {$file->name}";
                        continue;
                    }

                    $zipFileName = $this->getUniqueFileName($zip, $file->name);

                    if ($zip->addFromString($zipFileName, $fileContent)) {
                        $addedFiles++;
                    } else {
                        $errors[] = "Could not add file to zip: {$file->name}";
                    }
                } else {
                    $errors[] = "File not found: {$file->name}";
                }
            } catch (\Exception $e) {
                $errors[] = "Error processing file {$file->name}: " . $e->getMessage();
            }
        }

        $zip->close();

        if ($addedFiles === 0) {
            @unlink($zipPath);
            throw new \Exception('No files could be added to the archive');
        }

        // Log errors if any
        if (!empty($errors)) {
            Log::warning('Bulk download had errors', [
                'errors' => $errors,
                'total_files' => $files->count(),
                'added_files' => $addedFiles
            ]);
        }

        return $zipPath;
    }

    private function getZipPath(string $zipName): string
    {
        $tempDir = storage_path('app/temp/bulk-downloads');

        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        // Clean up old files (older than 1 hour)
        $this->cleanupOldFiles($tempDir);

        return $tempDir . '/' . $zipName;
    }

    private function getUniqueFileName(ZipArchive $zip, string $fileName): string
    {
        $baseName = pathinfo($fileName, PATHINFO_FILENAME);
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        $counter = 1;
        $uniqueName = $fileName;

        while ($zip->locateName($uniqueName) !== false) {
            $uniqueName = $baseName . '_' . $counter . ($extension ? '.' . $extension : '');
            $counter++;
        }

        return $uniqueName;
    }

    private function cleanupOldFiles(string $directory): void
    {
        $files = glob($directory . '/*.zip');
        $now = time();

        foreach ($files as $file) {
            if (is_file($file) && ($now - filemtime($file) > 3600)) {
                @unlink($file);
            }
        }
    }
}
