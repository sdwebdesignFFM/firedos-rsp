<?php

namespace App\Http\Controllers;

use App\Actions\StoreFolderFile;
use App\Http\Requests\StoreFileRequest;
use App\Models\File;

class FileController extends Controller
{
    public function __invoke(StoreFileRequest $request)
    {
        // TODO
        $this->authorize('create', File::class);

        StoreFolderFile::run($request->file('file'));

        return back();
    }
}
