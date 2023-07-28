<?php

namespace App\Actions;

use App\Models\Folder;
use App\Models\User;
use Illuminate\Support\Collection;
use Lorisleiva\Actions\Concerns\AsAction;

class GetAccessibleFolders
{
    use AsAction;

    /**
     * Get the accessible folders for the given user.
     */
    public function handle(User $user, Folder $folder = null): Collection
    {
        $ownFolderIds = $this->getOwnFolderIds($user, $folder);
        $directlyAssignedFolderIds = $this->getDirectlyAssignedFolderIds($user, $folder);
        $indirectlyAssignedFolderIds = $this->getIndirectlyAssignedFolderIds($user, $folder);

        $folderIds = array_unique(
            array_merge(
                $ownFolderIds,
                $directlyAssignedFolderIds,
                $indirectlyAssignedFolderIds
            )
        );

        if (count($folderIds) === 0) {
            return collect();
        }

        return Folder::query()->whereIn('id', $folderIds)
            ->with('owner')
            ->when(!$folder, function ($query) use ($folderIds) {
                $query->where(function ($query) use ($folderIds) {
                    $query->whereNull('parent_id')
                        ->orWhereNotIn('parent_id', $folderIds);
                });
            })
            ->get();
    }

    private function getOwnFolderIds(User $user, Folder $folder = null)
    {
        return Folder::where('owner_id', $user->id)
            ->when(
                $folder,
                fn ($query) => $query->where('parent_id', $folder->id)
            )
            ->pluck('id')
            ->toArray();
    }

    private function getDirectlyAssignedFolderIds(User $user, Folder $folder = null)
    {
        return $user->directlyAssignedShares()
            ->whereHas('folder')
            ->when($folder, fn ($query) => $query->whereHas(
                'folder',
                fn ($query) => $query->where('parent_id', $folder->id)
            ))
            ->get()
            ->pluck('folder_id')
            ->toArray();
    }

    private function getIndirectlyAssignedFolderIds(User $user, Folder $folder = null)
    {
        return $user->indirectlyAssignedShares()
            ->whereHas('folder')
            ->when($folder, fn ($query) => $query->whereHas(
                'folder',
                fn ($query) => $query->where('parent_id', $folder->id)
            ))
            ->get()
            ->pluck('folder_id')
            ->toArray();
    }
}
