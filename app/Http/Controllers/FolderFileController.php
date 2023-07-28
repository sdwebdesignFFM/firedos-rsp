<?php

namespace App\Http\Controllers;

use App\Actions\StoreFolderFile;
use App\Http\Requests\StoreFileRequest;
use App\Models\Folder;

class FolderFileController extends Controller
{
    public function __invoke(StoreFileRequest $request, Folder $folder)
    {
        $this->authorize('update', $folder);

        StoreFolderFile::run($request->file('file'), $folder);

        return back();
    }
}
