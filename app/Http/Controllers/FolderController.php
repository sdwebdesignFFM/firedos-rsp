<?php

namespace App\Http\Controllers;

use App\Actions\GetAccessibleFiles;
use App\Actions\GetAccessibleFolders;
use App\Http\Requests\FolderRequest;
use App\Models\Folder;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class FolderController extends Controller
{
    public function index()
    {
        return Inertia::render('Folders/Index', [
            'folder' => auth()->user()->getRootFolder(),
            'folders' => $folders = GetAccessibleFolders::run(auth()->user()),
            'files' => GetAccessibleFiles::run(auth()->user(), $folders),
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

        return redirect()->route('folders.show', $folder->virtualPath);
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

        return Inertia::render('Folders/Show', [
            'folder' => $folder,
            'folders' => $folders = GetAccessibleFolders::run(auth()->user(), $folder),
            'files' => GetAccessibleFiles::run(auth()->user(), $folders, $folder)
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

        // TODO: Delete files recursively. And add soft deletes.
        DB::transaction(function () use ($folder) {
            $folder->descendants()->delete();
            $folder->delete();
        });
        return back();
    }
}
