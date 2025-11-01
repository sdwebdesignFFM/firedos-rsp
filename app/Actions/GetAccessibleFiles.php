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

        if ($this->isSharedFolderOnRoot($folder, $user)) {
            return $this->getSharedFolderFiles($user);
        }

        if ($this->isRootFolder($folder)) {
            return $this->getRootFolderFiles($user);
        }

        return $this->getFolderFiles($user, $folder);
    }

    private function getSharedFolderFiles(User $user): Collection
    {
        $directlyAssignedFileIds = $this->getAssignedFileIds(
            user: $user,
            relation: 'directlyAssignedShares'
        );

        $indirectlyAssignedFileIds = $this->getAssignedFileIds(
            user: $user,
            relation: 'indirectlyAssignedShares'
        );

        $fileIds = $directlyAssignedFileIds
            ->concat($indirectlyAssignedFileIds)
            ->unique();

        if ($fileIds->isEmpty()) {
            return collect();
        }

        return File::query()
            ->with(['shares.sharedWithUser', 'shares.sharedWithExternalUser', 'shares.sharedWithGroup', 'owner'])
            ->whereIn('id', $fileIds)
            ->get()
            ->each(fn ($file) => $file->append(['signed_url', 'thumbnail_url', 'can_write_by_user', 'can_delete_by_user']));
    }

    private function getRootFolderFiles(User $user): Collection
    {
        $ownFileIds = $this->getOwnFileIds($user, $user->getRootFolder());

        return File::query()
            ->with(['shares.sharedWithUser', 'shares.sharedWithExternalUser', 'shares.sharedWithGroup', 'owner'])
            ->whereIn('id', $ownFileIds)
            ->get()
            ->each(fn ($file) => $file->append(['signed_url', 'thumbnail_url', 'can_write_by_user', 'can_delete_by_user']));
    }

    private function getOwnFileIds(User $user, ?Folder $folder = null)
    {
        return File::where('owner_id', $user->id)
            ->when(
                $folder,
                fn ($query) => $query->where('folder_id', $folder->id)
            )
            ->pluck('id');
    }

    private function getAssignedFileIds(User $user, string $relation, ?Folder $folder = null)
    {
        $user->load('groups');

        $groupIds = $user->groups->pluck('id');

        return $user->{$relation}()
            ->whereHasMorph('shareable', File::class)
            ->when($folder, fn ($query) => $query->whereHasMorph(
                'shareable',
                File::class,
                fn ($query) => $query->where('folder_id', $folder->id)
            ), function ($query) use ($user, $groupIds) {
                $query->whereHasMorph(
                    'shareable',
                    File::class,
                    fn ($query) => $query->whereNotExists(function ($subQuery) use ($user, $groupIds) {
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

    public function getFolderFiles(User $user, Folder $folder)
    {
        $ownFileIds = $this->getOwnFileIds($user, $folder);

        $directlyAssignedFileIds = $this->getAssignedFileIds(
            user: $user,
            relation: 'directlyAssignedShares',
            folder: $folder
        );
        $indirectlyAssignedFileIds = $this->getAssignedFileIds(
            user: $user,
            relation: 'indirectlyAssignedShares',
            folder: $folder
        );

        $fileIds = $ownFileIds
            ->concat($directlyAssignedFileIds)
            ->concat($indirectlyAssignedFileIds)
            ->unique();

        if ($fileIds->isEmpty()) {
            return collect();
        }

        return File::query()
            ->with(['shares.sharedWithUser', 'shares.sharedWithExternalUser', 'shares.sharedWithGroup', 'owner'])
            ->whereIn('id', $fileIds)
            ->get()
            ->each(fn ($file) => $file->append(['signed_url', 'thumbnail_url', 'can_write_by_user', 'can_delete_by_user']));
    }

    private function isSharedFolderOnRoot(?Folder $folder, User $user): bool
    {
        return $folder &&
            $folder->is_shared_root &&
            $folder->owner_id === $user->id;
    }

    private function isRootFolder(?Folder $folder): bool
    {
        return ! $folder;
    }
}
