<?php

namespace App\Actions\FileFeed;

use App\Models\File;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Lorisleiva\Actions\Concerns\AsAction;

class GetFileFeed
{
    use AsAction;

    public function handle(User $user, string $activityType = 'all', int $limit = 20)
    {
        $query = match ($activityType) {
            'upload' => $this->uploadedFilesQuery($user),
            'share' => $this->sharedFilesQuery($user),
            default => $this->allActivitiesQuery($user),
        };

        return $query
            ->orderBy('activity_date', 'desc')
            ->cursorPaginate($limit);
    }

    private function uploadedFilesQuery(User $user)
    {
        // Use the ownedFiles relationship from User model
        return $user->ownedFiles()
            ->with(['owner', 'folder', 'tags'])
            ->select(
                'files.*',
                'files.created_at as activity_date',
                DB::raw("'upload' as activity_type"),
                DB::raw('NULL as shared_by_id')
            );
    }

    private function sharedFilesQuery(User $user)
    {
        // Get file IDs from both direct and indirect shares
        $directShareFileIds = $user->directlyAssignedShares()
            ->where('shareable_type', 'file')
            ->pluck('shareable_id');

        $indirectShareFileIds = $user->indirectlyAssignedShares()
            ->where('shareable_type', 'file')
            ->pluck('shareable_id');

        $sharedFileIds = $directShareFileIds->merge($indirectShareFileIds)->unique();

        return File::query()
            ->with(['owner', 'folder', 'tags'])
            ->select(
                'files.*',
                'shares.updated_at as activity_date',
                DB::raw("'share' as activity_type"),
                'shares.owner_id as shared_by_id'
            )
            ->join('shares', function ($join) {
                $join->on('files.id', '=', 'shares.shareable_id')
                    ->where('shares.shareable_type', 'file');
            })
            ->where(function ($query) use ($user) {
                $query->where('shares.shared_with_id', $user->id)
                    ->orWhereIn('shares.group_id', $user->groups()->pluck('groups.id'));
            })
            ->whereIn('files.id', $sharedFileIds);
    }

    private function allActivitiesQuery(User $user)
    {
        $uploads = $this->uploadedFilesQuery($user);
        $shares = $this->sharedFilesQuery($user);

        return $uploads->union($shares);
    }
}
