<?php

namespace App\Actions;

use App\Models\Folder;
use Illuminate\Http\File;
use Illuminate\Http\Request;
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
        $uploadName = $request->header('upload-name');

        $filePath = 'transfers/' . $request->patch . '/' . $uploadName;

        if (!Storage::exists($filePath)) {
            $this->createTempFile($filePath);
        }
        ray('exists');

        $currentSize = Storage::size($filePath);
        ray('size');
        if ($this->hasInvalidOffset($currentSize, $uploadOffset)) {
            return response()->json([
                'error' => 'Invalid upload offset',
            ], 400);
        }
        ray('appending');
        $this->appendChunk(
            filePath: $filePath,
            chunk: $request->getContent()
        );
        ray('append');

        $newSize = Storage::size($filePath);
        ray('newSize');
        if (!$this->fileIsComplete($newSize, $uploadLength)) {
            return response()->json([
                'message' => 'File chunk uploaded successfully',
            ], 200);
        }

        // if ($this->validateFile($filePath, $uploadName)->fails()) {
        //     $this->deleteFile($filePath);

        //     return response()->json([
        //         'error' => 'Invalid file',
        //     ], 422);
        // }

        // Storage::move($filePath, 'transfers/' . $request->patch . '/' . $uploadName);
        StoreFile::run($filePath, $folder);
        ray('store');

        return response()->json([
            'message' => 'File uploaded successfully',
        ], 200);
    }

    private function createTempFile($filePath)
    {
        Storage::put($filePath, '');
    }

    private function hasInvalidOffset(int $currentSize, int $uploadOffset)
    {
        $allowedOffset = 1024;
        if (abs($currentSize - $uploadOffset) > $allowedOffset) {
            return true;
        }

        return false;
    }

    private function appendChunk($filePath, $chunk)
    {
        Storage::append($filePath, $chunk);
    }

    private function fileIsComplete(int $newSize, int $uploadLength)
    {
        $allowedOffset = 1024;
        if (abs($newSize - $uploadLength) > $allowedOffset) {
            return false;
        }

        return true;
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
     * @param mixed $filePath
     * @return void
     */
    private function deleteFile($filePath)
    {
        Storage::delete($filePath);
    }
}
