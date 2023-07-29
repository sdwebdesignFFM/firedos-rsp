<?php

namespace App\Http\Controllers;

use App\Actions\StoreFolderFile;
use App\Http\Requests\StoreFileRequest;
use App\Models\File;

class FileController extends Controller
{
    public function store(StoreFileRequest $request)
    {
        $this->authorize('create', File::class);

        StoreFolderFile::run($request->file('file'));

        return back();
    }

    public function destroy(File $file)
    {
        $this->authorize('delete', $file);

        $file->shares()->delete();
        $file->delete();

        return back();
    }
}
