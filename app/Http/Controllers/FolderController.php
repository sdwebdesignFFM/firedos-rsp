<?php

namespace App\Http\Controllers;

use App\Actions\DeleteFoldersRecursively;
use App\Actions\GetAccessibleFiles;
use App\Actions\GetAccessibleFolders;
use App\Http\Requests\FolderRequest;
use App\Models\Folder;
use Inertia\Inertia;

class FolderController extends Controller
{
    public function index()
    {
        return Inertia::render('Folders/Index', [
            'folder' => auth()->user()->getRootFolder(),
            'folders' => $folders = GetAccessibleFolders::run(auth()->user()),
            'files' => GetAccessibleFiles::run(auth()->user(), $folders),
            'isRootFolder' => true,
        ]);
    }

    public function store(FolderRequest $request)
    {
        if ($request->filled('parentId')) {
            $this->authorize('create', Folder::findOrFail($request->safe()->parentId));
        }

        $folder = Folder::create([
            'name' => $request->safe()->name,
            'parent_id' => $request->safe()?->parentId ?? null,
            'owner_id' => auth()->id(),
        ]);

        if ($request->filled('shareWithUsers') || $request->filled('shareWithGroups')) {
            $folder->share(
                users: $request->safe()->shareWithUsers ?? [],
                groups: $request->safe()->shareWithGroups ?? [],
                permission: $request->safe()->permission ?? 'read'
            );
        }

        if (!$request->filled('parentId')) {
            return redirect()->route('folders.index');
        }

        return redirect()->route('folders.show', $folder);
    }

    public function show(Folder $folder)
    {
        $this->authorize('view', $folder);

        $folders = $folders = GetAccessibleFolders::run(auth()->user(), $folder);

        if (request()->wantsJson()) {
            return [
                'folder' => $folder->load('owner'),
                'folders' => $folders
            ];
        }

        return Inertia::render('Folders/Index', [
            'folder' => $folder->load('owner'),
            'folders' => $folders,
            'files' => GetAccessibleFiles::run(auth()->user(), $folders, $folder),
        ]);
    }

    public function update(FolderRequest $request, Folder $folder)
    {
        $this->authorize('update', $folder);

        $folder->update([
            'name' => $request->safe()->name,
            'parent_id' => $request->safe()->parentId ?? $folder->parent_id,
        ]);

        return back();
    }

    public function destroy(Folder $folder)
    {
        $this->authorize('delete', $folder);

        DeleteFoldersRecursively::run($folder);

        return back();
    }
}
