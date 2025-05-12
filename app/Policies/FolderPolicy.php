<?php

namespace App\Policies;

use App\Models\Folder;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class FolderPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        //
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Folder $folder): Response
    {
        $this->loadShares($user);

        return $user->canAccessFolder($folder)
            ? Response::allow()
            : Response::deny('This folder does not exist.', 404);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, ?Folder $folder): Response
    {
        $this->loadShares($user);

        return $user->canWriteFolder($folder)
            ? Response::allow()
            : Response::deny('You do not have permission to edit this folder or create a subfolder.');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Folder $folder): Response
    {
        $this->loadShares($user);

        return $user->canWriteFolder($folder) && !$folder->isOneDriveFolder()
            ? Response::allow()
            : Response::deny('You do not have permission to edit this folder or create a subfolder.');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Folder $folder): Response
    {
        $this->loadShares($user);

        return $user->canDeleteFolder($folder) && !$folder->isOneDriveFolder()
            ? Response::allow()
            : Response::deny('You do not have permission to delete this folder.');
    }

    public function share(User $user, Folder $folder): Response
    {
        $this->loadShares($user);

        return $user->canWriteFolder($folder)
            ? Response::allow()
            : Response::deny('You do not have permission to share this folder.');
    }

    private function loadShares(User $user): void
    {
        $user->load([
            'directlyAssignedShares',
            'indirectlyAssignedShares'
        ]);
    }
}
