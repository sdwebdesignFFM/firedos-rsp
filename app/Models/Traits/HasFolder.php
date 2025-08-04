<?php

namespace App\Models\Traits;

use App\Models\Enums\SharePermissionType;
use App\Models\Folder;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasFolder
{
    protected static function bootHasFolder()
    {
        static::created(function ($user) {
            // Create root folder
            $user->ownedFolders()->create([
                'name' => $user->email,
                'parent_id' => null,
            ]);

            // Create shared folder
            $user->ownedFolders()->create([
                'name' => 'Shared',
                'parent_id' => null,
                'is_shared_root' => true,
            ]);
        });

        static::deleting(function ($user) {
            $user->ownedFolders()->delete();
        });
    }

    public function ownedFolders(): HasMany
    {
        return $this->hasMany(Folder::class, 'owner_id');
    }

    public function getRootFolder(): Folder | null
    {
        return $this->ownedFolders()
            ->where('parent_id', null)
            ->where('is_shared_root', false)
            ->first();
    }

    public function getSharedFolder(): Folder | null
    {
        return $this->ownedFolders()
            ->where('parent_id', null)
            ->where('is_shared_root', true)
            ->first();
    }

    public function canAccessFolder(Folder $folder): bool
    {
        return $this->id === $folder->owner_id
            || $this->directlyAssignedShares->contains(
                fn($share) =>
                $share->shareable_id === $folder->id && $share->shareable_type === 'folder'
            )
            || $this->indirectlyAssignedShares->contains(
                fn($share) =>
                $share->shareable_id === $folder->id && $share->shareable_type === 'folder'
            );
    }

    public function canWriteFolder(Folder $folder): bool
    {
        return $this->id === $folder->owner_id
            || $this->directlyAssignedShares->contains(
                fn($share) =>
                $share->shareable_id === $folder->id &&
                    $share->shareable_type === 'folder' &&
                    ($share->permission === SharePermissionType::WRITE ||
                        $share->permission === SharePermissionType::DELETE)
            )
            || $this->indirectlyAssignedShares->contains(
                fn($share) =>
                $share->shareable_id === $folder->id &&
                    $share->shareable_type === 'folder' &&
                    ($share->permission === SharePermissionType::WRITE ||
                        $share->permission === SharePermissionType::DELETE)
            );
    }

    public function canDeleteFolder(Folder $folder): bool
    {
        return $this->id === $folder->owner_id
            || $this->directlyAssignedShares->contains(
                fn($share) =>
                $share->shareable_id === $folder->id &&
                    $share->shareable_type === 'folder' &&
                    $share->permission === SharePermissionType::DELETE
            )
            || $this->indirectlyAssignedShares->contains(
                fn($share) =>
                $share->shareable_id === $folder->id &&
                    $share->shareable_type === 'folder' &&
                    $share->permission === SharePermissionType::DELETE
            );
    }
}
