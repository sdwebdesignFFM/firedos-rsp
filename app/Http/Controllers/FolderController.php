<?php

namespace App\Http\Controllers;

use App\Actions\GetAccessibleFolders;
use App\Models\Folder;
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

    public function show(Folder $folder)
    {
        $this->authorize('view', $folder);

        $folders = GetAccessibleFolders::run(auth()->user(), $folder);

        return Inertia::render('Folders/Show', [
            'folder' => $folder,
            'folders' => $folders,
        ]);
    }
}
