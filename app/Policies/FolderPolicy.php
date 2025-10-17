<?php

namespace App\Policies;

use App\Models\Folder;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class FolderPolicy
{
    /**
     * Perform pre-authorization checks before other policy methods.
     */
    public function before(User $user): ?bool
    {
        // Load shares once for all policy checks
        if (! $user->relationLoaded('directlyAssignedShares') || ! $user->relationLoaded('indirectlyAssignedShares')) {
            $user->load(['directlyAssignedShares', 'indirectlyAssignedShares']);
        }

        // Super admin bypass (if applicable)
        // if ($user->isSuperAdmin()) {
        //     return true;
        // }

        return null;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Folder $folder): Response
    {
        if ($user->canAccessFolder($folder)) {
            return Response::allow();
        }

        return Response::deny('You do not have permission to view this folder.', 404);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, ?Folder $parentFolder = null): Response
    {
        // Creating in root (no parent folder specified)
        if (! $parentFolder) {
            return Response::allow();
        }

        // Check if user can write to the parent folder
        if ($user->canWriteFolder($parentFolder)) {
            return Response::allow();
        }

        return Response::deny('You do not have permission to create folders in this location.');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Folder $folder): Response
    {
        // Prevent updating OneDrive folders
        if ($folder->isOneDriveFolder()) {
            return Response::deny('OneDrive folders cannot be modified.');
        }

        // Prevent updating shared root folders
        if ($folder->is_shared_root) {
            return Response::deny('Shared root folders cannot be modified.');
        }

        if ($user->canWriteFolder($folder)) {
            return Response::allow();
        }

        return Response::deny('You do not have permission to update this folder.');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Folder $folder): Response
    {
        // Prevent deleting OneDrive folders
        if ($folder->isOneDriveFolder()) {
            return Response::deny('OneDrive folders cannot be deleted.');
        }

        // Prevent deleting root folders
        if ($folder->parent_id === null) {
            return Response::deny('Root folders cannot be deleted.');
        }

        // Prevent deleting shared root folders
        if ($folder->is_shared_root) {
            return Response::deny('Shared root folders cannot be deleted.');
        }

        if ($user->canDeleteFolder($folder)) {
            return Response::allow();
        }

        return Response::deny('You do not have permission to delete this folder.');
    }

    /**
     * Determine whether the user can share the folder.
     */
    public function share(User $user, Folder $folder): Response
    {
        // Only owners or users with write permission can share
        if ($user->canWriteFolder($folder)) {
            return Response::allow();
        }

        return Response::deny('You do not have permission to share this folder.');
    }

    /**
     * Determine whether the user can move the folder.
     */
    public function move(User $user, Folder $folder): Response
    {
        // Prevent moving OneDrive folders
        if ($folder->isOneDriveFolder()) {
            return Response::deny('OneDrive folders cannot be moved.');
        }

        // Prevent moving root folders
        if ($folder->parent_id === null) {
            return Response::deny('Root folders cannot be moved.');
        }

        // Prevent moving shared root folders
        if ($folder->is_shared_root) {
            return Response::deny('Shared root folders cannot be moved.');
        }

        if ($user->canWriteFolder($folder)) {
            return Response::allow();
        }

        return Response::deny('You do not have permission to move this folder.');
    }
}
