<?php

namespace App\Http\Controllers;

use App\Actions\CreateOrUpdateShares;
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
        $data = [
            'folder' => auth()->user()->getRootFolder(),
            'folders' => $folders = GetAccessibleFolders::run(auth()->user()),
            'files' => GetAccessibleFiles::run(auth()->user(), $folders),
            'isRootFolder' => true
        ];

        if (request()->wantsJson()) {
            return $data;
        }

        return Inertia::render('Folders/Index', $data);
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

        if ($request->filled('userShares') || $request->filled('groupShares')) {
            CreateOrUpdateShares::run(
                shareable: $folder,
                userShares: $request->safe()->userShares ?? [],
                groupShares: $request->safe()->groupShares ?? [],
                message: $request->safe()?->message ?? null,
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

        $data = [
            'folder' => $folder->load(['owner', 'shares']),
            'folders' => $folders = GetAccessibleFolders::run(auth()->user(), $folder),
            'files' => GetAccessibleFiles::run(auth()->user(), $folders, $folder)
        ];

        if (request()->wantsJson()) {
            return $data;
        }

        return Inertia::render('Folders/Index', $data);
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
        $parentFolder = $folder->parent;
        DeleteFoldersRecursively::run($folder);

        return to_route('folders.show', $parentFolder);
    }
}
