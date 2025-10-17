<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Services\MicrosoftGraphService;
use Illuminate\Support\Facades\Storage;

class FileDownloadController extends Controller
{
    public function __invoke(File $file)
    {
        if ($file->isOneDriveFile()) {
            return response()->streamDownload(function () use ($file) {
                $fileContents = app(MicrosoftGraphService::class)->getDriveItemContent(
                    driveId: config('services.azure.drive_id'),
                    driveItemId: $file->onedrive_id
                );
                while (! $fileContents->eof()) {
                    echo $fileContents->read(1024);
                }
            }, $file->name, ['Content-Type' => $file->mime_type]);
        }

        return Storage::download($file->path, $file->name);
    }
}
