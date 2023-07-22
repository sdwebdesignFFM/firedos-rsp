<?php

namespace App\Http\Controllers;

use App\Actions\GetAccessibleFolders;
use App\Models\Folder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FolderController extends Controller
{
    public function index()
    {
        $folders = GetAccessibleFolders::run(auth()->user());

        return Inertia::render('Folders/Index', [
            'folders' => $folders,
        ]);
    }

    /**
     * Display the specified resource.
     * It's important to note that the $virtualFolderPath parameter is a string
     * and not a Folder model instance. This is because we want to be able to
     * access folders that are not directly owned by the user but are shared.
     * Example: /folders/subfolder1/subfolder2/subfolder3 etc.
     * See virtualPath() method in Folder model.
     */
    public function show(string $virtualFolderPath)
    {
        $slugs = collect(explode('/', $virtualFolderPath));
        $folder = Folder::whereSlug($slugs->pop())->firstOrFail();


        $slugs->reduce(function ($currentFolder, $slug) {
            if ($currentFolder->parent === null || $currentFolder->parent->slug !== $slug) {
                // throw new ModelNotFoundException('The folder hierarchy is incorrect.');
            }

            return $currentFolder->parent;
        }, $folder);

        $this->authorize('view', $folder);

        $folders = GetAccessibleFolders::run(auth()->user(), $folder);

        return Inertia::render('Folders/Show', [
            'folder' => $folder,
            'folders' => $folders,
        ]);
    }
}
