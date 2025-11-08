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
    public function handle(User $user, ?Folder $folder = null): Collection
    {
        if ($this->isSharedFolderOnRoot($folder, $user)) {
            return $this->getSharedFolderContents($user);
        }

        if ($this->isRootFolder($folder)) {
            return $this->getRootFolderContents($user);
        }

        return $this->getFolderContents($user, $folder);
    }

    /**
     * Get accessible folders for move modal with exclusions.
     */
    public static function forMove(User $user, ?Folder $current = null, ?Folder $exclude = null): Collection
    {
        return (new static)->handleForMove($user, $current, $exclude);
    }

    private function handleForMove(User $user, ?Folder $folder = null, ?Folder $exclude = null): Collection
    {
        if ($this->isSharedFolderOnRoot($folder, $user)) {
            return $this->getSharedFolderContents($user, $exclude);
        }

        if ($this->isRootFolder($folder)) {
            return $this->getRootFolderContents($user, $exclude);
        }

        return $this->getFolderContents($user, $folder, $exclude);
    }

    private function getSharedFolderContents(User $user, ?Folder $exclude = null): Collection
    {
        $directlyAssignedFolderIds = $this->getAssignedFolderIds(
            user: $user,
            relation: 'directlyAssignedShares'
        );

        $indirectlyAssignedFolderIds = $this->getAssignedFolderIds(
            user: $user,
            relation: 'indirectlyAssignedShares'
        );

        $folderIds = $directlyAssignedFolderIds
            ->concat($indirectlyAssignedFolderIds)
            ->unique();

        if ($folderIds->isEmpty()) {
            return collect();
        }

        return Folder::query()
            ->with(['shares.sharedWithUser', 'shares.sharedWithExternalUser', 'shares.sharedWithGroup', 'owner'])
            ->withCount('children')
            ->whereIn('id', $folderIds)
            ->where(function ($query) use ($folderIds) {
                $query->whereNull('parent_id')
                    ->orWhereNotIn('parent_id', $folderIds);
            })
            ->when($exclude, function ($query) use ($exclude) {
                $excludeIds = collect([$exclude->getKey()])
                    ->merge($exclude->descendants()->pluck('id'));
                $query->whereNotIn('id', $excludeIds);
            })
            ->get()
            ->each(fn ($f) => $f->append(['can_write_by_user', 'can_delete_by_user']));
    }

    private function getOwnFolderIds(User $user, ?Folder $folder = null): Collection
    {
        return Folder::query()
            ->where('owner_id', $user->id)
            ->when(
                $folder,
                fn ($query) => $query->where('parent_id', $folder->id)
            )
            ->pluck('id');
    }

    private function getAssignedFolderIds(User $user, string $relation, ?Folder $folder = null)
    {
        return $user->{$relation}()
            ->whereHasMorph('shareable', Folder::class)
            ->when($folder, fn ($query) => $query->whereHasMorph(
                'shareable',
                Folder::class,
                fn ($query) => $query->where('parent_id', $folder->id)
            ))
            ->pluck('shareable_id');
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

    private function getRootFolderContents(User $user, ?Folder $exclude = null): Collection
    {
        $ownFolderIds = $this->getOwnFolderIds($user, $user->getRootFolder());
        $sharedFolderId = $user->getSharedFolder()->id;

        return Folder::query()
            ->with(['shares.sharedWithUser', 'shares.sharedWithExternalUser', 'shares.sharedWithGroup', 'owner'])
            ->withCount('children')
            ->whereIn('id', [...$ownFolderIds, $sharedFolderId])
            ->when($exclude, function ($query) use ($exclude) {
                $excludeIds = collect([$exclude->getKey()])
                    ->merge($exclude->descendants()->pluck('id'));
                $query->whereNotIn('id', $excludeIds);
            })
            ->get()
            ->each(fn ($f) => $f->append(['can_write_by_user', 'can_delete_by_user']));
    }

    private function getFolderContents(User $user, ?Folder $folder = null, ?Folder $exclude = null): Collection
    {
        $ownFolderIds = $this->getOwnFolderIds($user, $folder);

        $directlyAssignedFolderIds = $this->getAssignedFolderIds(
            user: $user,
            relation: 'directlyAssignedShares',
            folder: $folder
        );
        $indirectlyAssignedFolderIds = $this->getAssignedFolderIds(
            user: $user,
            relation: 'indirectlyAssignedShares',
            folder: $folder
        );

        $folderIds = $ownFolderIds
            ->concat($directlyAssignedFolderIds)
            ->concat($indirectlyAssignedFolderIds)
            ->unique();

        if ($folderIds->isEmpty()) {
            return collect();
        }

        return Folder::query()
            ->with(['shares.sharedWithUser', 'shares.sharedWithExternalUser', 'shares.sharedWithGroup', 'owner'])
            ->withCount('children')
            ->whereIn('id', $folderIds)
            ->when(! $folder, function ($query) use ($folderIds) {
                $query->where(function ($query) use ($folderIds) {
                    $query->whereNull('parent_id')
                        ->orWhereNotIn('parent_id', $folderIds);
                });
            })
            ->when($exclude, function ($query) use ($exclude) {
                $excludeIds = collect([$exclude->getKey()])
                    ->merge($exclude->descendants()->pluck('id'));
                $query->whereNotIn('id', $excludeIds);
            })
            ->get()
            ->each(fn ($f) => $f->append(['can_write_by_user', 'can_delete_by_user']));
    }
}
