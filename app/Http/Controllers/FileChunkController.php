<?php

namespace App\Http\Controllers;

use App\Actions\HandleFileChunkUpload;
use App\Models\File;
use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class FileChunkController extends Controller
{
    public function store(Request $request)
    {
        $this->authorize('create', File::class);

        $this->validate($request, [
            'filepond' => 'required|string',
        ]);

        $metaData = json_decode($request->filepond, true);
        $path = config('filesystems.disks.do.root')
            . '/data-storage/'
            . sha1(uniqid())
            . '.'
            . pathinfo($metaData['filename'], PATHINFO_EXTENSION);

        $response = Storage::disk('do')->getClient()
            ->createMultipartUpload([
                'Bucket' => config('filesystems.disks.do.bucket'),
                'Key' => $path,
                'ContentType' => $metaData['contentType'],
            ]);

        Cache::put("upload_path_{$response['UploadId']}", $path, now()->addHours(24));

        return response($response['UploadId'], 200, [
            'Content-Type' => 'text/plain'
        ]);
    }

    public function update(Request $request, ?Folder $folder = null)
    {
        if ($folder) {
            $this->authorize('update', $folder);
        } else {
            $this->authorize('create', File::class);
        }

        $this->validate($request, [
            'uploadId' => 'required|string',
        ]);

        if (
            !$request->hasHeader('upload-length') ||
            !$request->hasHeader('upload-offset') ||
            !$request->hasHeader('upload-name')
        ) {
            return response()->json([
                'error' => 'Missing headers',
            ], 400);
        }

        return HandleFileChunkUpload::run($request, $folder);
    }
}
