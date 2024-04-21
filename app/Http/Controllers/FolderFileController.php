<?php

namespace App\Http\Controllers;

use App\Actions\AssignTagsToModel;
use App\Actions\StoreFile;
use App\Http\Requests\StoreFileRequest;
use App\Models\Folder;

class FolderFileController extends Controller
{
    public function __invoke(StoreFileRequest $request, Folder $folder)
    {
        $this->authorize('update', $folder);

        collect($request->file('files'))
            ->each(fn ($file) => StoreFile::run($file, $folder));


        // $request->whenFilled('tags', fn ($tags) => AssignTagsToModel::run($tags, $file));

        return back();
    }
}
