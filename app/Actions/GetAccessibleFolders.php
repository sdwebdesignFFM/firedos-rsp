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
        $ownFolderIds = $this->getOwnFolderIds($user, $folder ?? $user->getRootFolder());
        $directlyAssignedFolderIds = $this->getAssignedFolderIds($user, $folder, 'directlyAssignedShares');
        $indirectlyAssignedFolderIds = $this->getAssignedFolderIds($user, $folder, 'indirectlyAssignedShares');

        $folderIds = $ownFolderIds
            ->concat($directlyAssignedFolderIds)
            ->concat($indirectlyAssignedFolderIds)
            ->unique();

        if ($folderIds->isEmpty()) {
            return collect();
        }

        return Folder::query()->whereIn('id', $folderIds)
            ->with(['shares.sharedWithUser', 'owner'])
            ->when(!$folder, function ($query) use ($folderIds) {
                $query->where(function ($query) use ($folderIds) {
                    $query->whereNull('parent_id')
                        ->orWhereNotIn('parent_id', $folderIds);
                });
            })
            ->get();
    }

    private function getOwnFolderIds(User $user, Folder $folder = null): Collection
    {
        return Folder::query()->where('owner_id', $user->id)
            ->when(
                $folder,
                fn ($query) => $query->where('parent_id', $folder->id)
            )
            ->pluck('id');
    }

    private function getAssignedFolderIds(User $user, Folder $folder = null, string $relation)
    {
        return $user->{$relation}()
            ->whereHasMorph('shareable', Folder::class)
            ->when($folder, fn ($query) => $query->whereHasMorph(
                'shareable',
                Folder::class,
                fn ($query) => $query->where('parent_id', $folder->id)
            ))
            ->get()
            ->pluck('shareable_id');
    }
}
