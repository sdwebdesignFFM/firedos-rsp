<?php

namespace App\Actions;

use App\Models\File;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Support\Collection;
use Lorisleiva\Actions\Concerns\AsAction;

class GetAccessibleFiles
{
    use AsAction;

    public function handle(User $user, Folder $folder = null): Collection
    {
        $ownFileIds = $this->getOwnFileIds($user, $folder);
        $directlyAssignedFileIds = $this->getDirectlyAssignedFileIds($user, $folder);
        $indirectlyAssignedFileIds = $this->getIndirectlyAssignedFileIds($user, $folder);

        $fileIds = array_unique(
            array_merge(
                $ownFileIds,
                $directlyAssignedFileIds,
                $indirectlyAssignedFileIds
            )
        );

        if (count($fileIds) === 0) {
            return collect();
        }



        return File::query()->whereIn('id', $fileIds)
            ->with('owner')
            ->when(!$folder, function ($query) use ($user) {
                $query->where(function ($query) use ($user) {
                    $accessibleFolderIds = GetAccessibleFolders::run($user)
                        ->pluck('id');
                    $query->whereNull('folder_id')
                        ->orWhereNotIn('folder_id', $accessibleFolderIds);
                });
            })
            ->get();
    }

    private function getOwnFileIds(User $user, Folder $folder = null)
    {
        return File::where('owner_id', $user->id)
            ->when(
                $folder,
                fn ($query) => $query->where('folder_id', $folder->id)
            )
            ->pluck('id')
            ->toArray();
    }

    private function getDirectlyAssignedFileIds(User $user, Folder $folder = null)
    {
        return $user->directlyAssignedShares()
            ->whereHas('file')
            ->when($folder, fn ($query) => $query->whereHas(
                'file',
                fn ($query) => $query->where('folder_id', $folder->id)
            ))
            ->get()
            ->pluck('file_id')
            ->toArray();
    }

    private function getIndirectlyAssignedFileIds(User $user, Folder $folder = null)
    {
        return $user->indirectlyAssignedShares()
            ->whereHas('file')
            ->when($folder, fn ($query) => $query->whereHas(
                'file',
                fn ($query) => $query->where('folder_id', $folder->id)
            ))
            ->get()
            ->pluck('file_id')
            ->toArray();
    }
}
