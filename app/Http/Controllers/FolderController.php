<?php

namespace App\Http\Controllers;

use App\Actions\CreateOrUpdateShares;
use App\Actions\DeleteFoldersRecursively;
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
        $user = request()->user()->load([
            'directlyAssignedShares',
            'indirectlyAssignedShares',
        ]);

        $rootFolder = $user->getRootFolder();
        $rootFolder->append(['breadcrumbs', 'can_write_by_user', 'can_delete_by_user']);

        // Check if we're in move mode (with authorization)
        $movingFolderId = request()->validate([
            'moving_folder_id' => 'nullable|exists:folders,id',
        ])['moving_folder_id'] ?? null;

        $excludeFolder = null;
        if ($movingFolderId) {
            $candidate = Folder::find($movingFolderId);
            $excludeFolder = $user->can('view', $candidate) ? $candidate : null;
        }

        $folders = $excludeFolder
            ? GetAccessibleFolders::forMove($user, null, $excludeFolder)
            : GetAccessibleFolders::run($user);

        $data = [
            'folder' => $rootFolder,
            'folders' => $folders,
            'files' => GetAccessibleFiles::run($user, $folders),
            'isRootFolder' => true,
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

        $owner = $request->user();
        $folder = DB::transaction(function () use ($owner, $request) {
            $folder = Folder::create([
                'name' => $request->safe()->name,
                'parent_id' => $request->safe()?->parentId ?? null,
                'owner_id' => $owner->id,
            ]);

            if ($request->filled('userShares') || $request->filled('groupShares')) {
                CreateOrUpdateShares::run(
                    shareable: $folder,
                    userShares: $request->safe()->userShares ?? [],
                    groupShares: $request->safe()->groupShares ?? [],
                    sharedBy: $owner,
                    message: $request->safe()?->message ?? null,
                );
            }

            return $folder;
        });

        if (! $request->filled('parentId')) {
            return redirect()->route('folders.index');
        }

        return redirect()->route('folders.show', $folder);
    }

    public function show(Folder $folder)
    {
        $this->authorize('view', $folder);

        if ($folder->isRootFolder()) {
            return to_route('folders.index');
        }

        $user = request()->user();
        $folder->load(['owner', 'shares.sharedWithUser', 'shares.sharedWithExternalUser', 'shares.sharedWithGroup']);
        $folder->append(['breadcrumbs', 'can_write_by_user', 'can_delete_by_user']);

        // Check if we're in move mode (with authorization)
        $movingFolderId = request()->validate([
            'moving_folder_id' => 'nullable|exists:folders,id',
        ])['moving_folder_id'] ?? null;

        $excludeFolder = null;
        if ($movingFolderId) {
            $candidate = Folder::find($movingFolderId);
            $excludeFolder = $user->can('view', $candidate) ? $candidate : null;
        }

        $folders = $excludeFolder
            ? GetAccessibleFolders::forMove($user, $folder, $excludeFolder)
            : GetAccessibleFolders::run($user, $folder);

        $data = [
            'folder' => $folder,
            'folders' => $folders,
            'files' => GetAccessibleFiles::run($user, $folders, $folder),
        ];

        if (request()->wantsJson()) {
            return $data;
        }

        return Inertia::render('Folders/Index', $data);
    }

    public function update(FolderRequest $request, Folder $folder)
    {
        $this->authorize('update', $folder);

        DB::transaction(function () use ($folder, $request) {
            if ($request->filled('parentId') && $folder->parent_id !== $request->safe()->parentId) {
                // get the shares of the parent folder and merge them with the shares of the folder
            }

            $folder->update([
                'name' => $request->safe()->name,
                'parent_id' => $request->safe()->parentId ?? $folder->parent_id,
            ]);
        });

        return back();
    }

    public function destroy(Folder $folder)
    {
        $this->authorize('delete', $folder);

        $parentFolder = $folder->parent;

        DeleteFoldersRecursively::run($folder);

        if ($parentFolder->isRootFolder()) {
            return to_route('folders.index');
        }

        return to_route('folders.show', $parentFolder);
    }
}
