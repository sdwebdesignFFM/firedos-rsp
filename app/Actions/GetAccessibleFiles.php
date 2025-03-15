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

    public function handle(User $user, ?Collection $accessibleFolders = null, ?Folder $folder = null): Collection
    {
        if ($accessibleFolders === null) {
            $accessibleFolders = GetAccessibleFolders::run($user, $folder);
        }

        $ownFileIds = $this->getOwnFileIds($user, $folder ?? $user->getRootFolder());
        $directlyAssignedFileIds = $this->getAssignedFileIds($user, $folder, 'directlyAssignedShares');
        $indirectlyAssignedFileIds = $this->getAssignedFileIds($user, $folder, 'indirectlyAssignedShares');

        $fileIds = $ownFileIds
            ->concat($directlyAssignedFileIds)
            ->concat($indirectlyAssignedFileIds)
            ->unique();

        if ($fileIds->isEmpty()) {
            return collect();
        }

        return File::query()->whereIn('id', $fileIds)
            ->with(['shares.sharedWithUser', 'shares.sharedWithExternalUser', 'owner'])
            ->when(!$folder, function ($query) use ($accessibleFolders) {
                $query->where(function ($query) use ($accessibleFolders) {
                    $accessibleFolderIds = $accessibleFolders
                        ->pluck('id');
                    $query->whereNull('folder_id')
                        ->orWhereNotIn('folder_id', $accessibleFolderIds);
                });
            })
            ->get();
    }

    private function getOwnFileIds(User $user, ?Folder $folder = null)
    {
        return File::where('owner_id', $user->id)
            ->when(
                $folder,
                fn($query) => $query->where('folder_id', $folder->id)
            )
            ->pluck('id');
    }

    private function getAssignedFileIds(User $user, ?Folder $folder = null, string $relation)
    {
        $user->load('groups');

        $groupIds = $user->groups->pluck('id');

        return $user->{$relation}()
            ->whereHasMorph('shareable', File::class)
            ->when($folder, fn($query) => $query->whereHasMorph(
                'shareable',
                File::class,
                fn($query) => $query->where('folder_id', $folder->id)
            ), function ($query) use ($user, $groupIds) {
                $query->whereHasMorph(
                    'shareable',
                    File::class,
                    fn($query) => $query->whereNotExists(function ($subQuery) use ($user, $groupIds) {
                        $subQuery->selectRaw(1)
                            ->from('shares')
                            ->whereColumn('shares.shareable_id', 'files.folder_id')
                            ->where(function ($q) use ($user, $groupIds) {
                                $q->where('shares.shared_with_id', $user->id)
                                    ->orWhereIn('shares.group_id', $groupIds);
                            })
                            ->whereNotNull('shares.shareable_id');
                    })
                );
            })
            ->get()
            ->pluck('shareable_id');
    }
}
