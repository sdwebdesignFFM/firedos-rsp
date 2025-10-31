<?php

namespace App\Actions;

use App\Models\Folder;
use Illuminate\Http\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Lorisleiva\Actions\Concerns\AsAction;

class HandleFileChunkUpload
{
    use AsAction;

    public function handle(Request $request, ?Folder $folder = null)
    {
        $uploadLength = (int) $request->header('upload-length');
        $uploadOffset = (int) $request->header('upload-offset');

        $uploadId = $request->uploadId;
        abort_if(! $uploadId, 400, 'Upload ID not found');

        $fileName = $request->header('upload-name');
        $path = Cache::get("upload_path_{$uploadId}");

        $chunkSize = 5 * 1024 * 1024;
        $partNumber = (int) ($uploadOffset / $chunkSize) + 1;
        $content = $request->getContent();

        // Append chunk
        if ($content) {
            $etag = $this->appendChunk(
                path: $path,
                uploadId: $uploadId,
                content: $content,
                partNumber: $partNumber
            );

            $parts = Cache::get("upload_parts_{$uploadId}", []);
            $parts[$partNumber] = [
                'ETag' => $etag,
                'PartNumber' => $partNumber,
            ];
            Cache::put("upload_parts_{$uploadId}", $parts, now()->addHours(24));
        }

        if (
            $this->fileIsComplete($uploadOffset + strlen($content), $uploadLength) &&
            $path &&
            $this->allPartsUploaded($parts, $uploadLength, $chunkSize)
        ) {
            $parts = collect($parts ?? [])
                ->sortBy('PartNumber')
                ->values()
                ->all();

            $this->completeUpload(
                path: $path,
                uploadId: $uploadId,
                parts: $parts ?? []
            );

            AssignFileToUser::run(
                fileName: $fileName,
                path: $path,
                folder: $folder
            );

            $this->cleanUp($uploadId);

            return response()->json([
                'message' => 'File uploaded successfully',
            ], 200);
        }

        return response()->json([
            'message' => 'File chunk uploaded successfully',
        ], 200);
        // if ($this->validateFile($filePath, $uploadName)->fails()) {
        //     $this->deleteFile($filePath);

        //     return response()->json([
        //         'error' => 'Invalid file',
        //     ], 422);
        // }

        // StoreFile::run($fileName, $folder);
    }

    private function appendChunk(string $path, string $uploadId, string $content, int $partNumber): string
    {
        $result = Storage::disk('do')->getClient()
            ->uploadPart([
                'Bucket' => config('filesystems.disks.do.bucket'),
                'Key' => $path,
                'UploadId' => $uploadId,
                'PartNumber' => $partNumber,
                'Body' => $content,
            ]);

        return $result['ETag'];
    }

    private function fileIsComplete(int $newSize, int $uploadLength)
    {
        $allowedOffset = 16;

        return abs($newSize - $uploadLength) <= $allowedOffset;
    }

    private function completeUpload(string $path, string $uploadId, array $parts)
    {
        $result = Storage::disk('do')->getClient()
            ->completeMultipartUpload([
                'Bucket' => config('filesystems.disks.do.bucket'),
                'Key' => $path,
                'UploadId' => $uploadId,
                'MultipartUpload' => [
                    'Parts' => $parts,
                ],
            ]);

        return $result;
    }

    private function cleanUp(string $uploadId)
    {
        Cache::forget("upload_path_{$uploadId}");
        Cache::forget("upload_parts_{$uploadId}");
    }

    private function validateFile($filePath, $originalFileName)
    {
        return Validator::make(
            ['file' => new File(Storage::path($filePath))],
            ['file' => 'file|mimes:pdf,docx,doc,xlsx,xls,pptx,ppt,txt,zip,jpg,jpeg,png,gif,json,tiff,tif,eps|max:120000']
        );
    }

    /**
     * Delete file and its folder
     *
     * @param  mixed  $filePath
     * @return void
     */
    private function deleteFile($filePath)
    {
        Storage::delete($filePath);
    }

    private function getUploadParts(string $uploadId): array
    {
        return Cache::get("upload_parts_{$uploadId}", []);
    }

    private function storeUploadParts(string $uploadId, array $parts): void
    {
        Cache::put("upload_parts_{$uploadId}", $parts, now()->addHours(24));
    }

    private function allPartsUploaded(array $parts, int $uploadLength, int $chunkSize): bool
    {
        $expectedParts = (int) ($uploadLength / $chunkSize) + ($uploadLength % $chunkSize ? 1 : 0);
        $actualParts = count($parts);

        if ($actualParts !== $expectedParts) {
            abort(400, 'Missing file chunks');
        }

        return true;
    }
}
