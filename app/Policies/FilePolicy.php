<?php

namespace App\Policies;

use App\Models\File;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class FilePolicy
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
    public function view(User $user, File $file): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, File $file): Response
    {
        $this->loadShares($user);

        return $user->canWriteFile($file) && ! $file->isOneDriveFile()
            ? Response::allow()
            : Response::deny('You do not have permission to update this file.');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, File $file): Response
    {
        $this->loadShares($user);

        return $user->canDeleteFile($file) && ! $file->isOneDriveFile()
            ? Response::allow()
            : Response::deny('You do not have permission to delete this file.');
    }

    public function share(User $user, File $file): Response
    {
        $this->loadShares($user);

        return $user->canWriteFile($file)
            ? Response::allow()
            : Response::deny('You do not have permission to share this file.');
    }

    private function loadShares(User $user): void
    {
        $user->loadMissing([
            'directlyAssignedShares',
            'indirectlyAssignedShares',
        ]);
    }
}
