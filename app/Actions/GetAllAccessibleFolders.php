<?php

namespace App\Actions;

use App\Models\Folder;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Lorisleiva\Actions\Concerns\AsAction;

class GetAllAccessibleFolders
{
    use AsAction;

    // TODO: Refactor this class with the GetAccessibleFolders action
    /**
     * Get all folders accessible to a user (owned + shared)
     * This is used for search functionality to get all folders a user can access
     * regardless of the current folder context
     */
    public function handle(?User $user = null): Collection
    {
        $user = $user ?? auth()->user();

        if (! $user) {
            return collect();
        }

        // Get all folders owned by the user
        $ownedFolders = Folder::where('owner_id', $user->id)->get();

        // Get folder IDs from direct shares
        $directShareFolderIds = $user->directlyAssignedShares()
            ->where('shareable_type', Folder::class)
            ->pluck('shareable_id');

        // Get folder IDs from indirect shares (through groups)
        $indirectShareFolderIds = $user->indirectlyAssignedShares()
            ->where('shareable_type', Folder::class)
            ->pluck('shareable_id');

        // Get all shared folders
        $sharedFolderIds = $directShareFolderIds->merge($indirectShareFolderIds)->unique();
        $sharedFolders = Folder::whereIn('id', $sharedFolderIds)->get();

        // Merge and return unique folders
        return $ownedFolders->merge($sharedFolders)->unique('id');
    }
}
