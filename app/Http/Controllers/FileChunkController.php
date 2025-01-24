<?php

namespace App\Http\Controllers;

use App\Actions\HandleFileChunkUpload;
use App\Models\File;
use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileChunkController extends Controller
{
    public function store()
    {
        $transferId = Str::uuid()->toString();

        Storage::disk('local')
            ->makeDirectory('transfers/' . $transferId);

        return response($transferId, 200, [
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
            'patch' => 'required|uuid',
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
