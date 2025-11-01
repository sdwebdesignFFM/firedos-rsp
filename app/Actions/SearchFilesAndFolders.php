<?php

namespace App\Actions;

use App\Models\File;
use App\Models\Folder;
use App\Models\SearchHistory;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Lorisleiva\Actions\Concerns\AsAction;

class SearchFilesAndFolders
{
    use AsAction;

    public function handle(
        string $query,
        array $filters = [],
        ?User $user = null,
        int $perPage = 20
    ): array {
        $user = $user ?? auth()->user();

        // Get accessible folders once at the beginning
        $accessibleFolderIds = GetAllAccessibleFolders::run($user)->pluck('id');

        // Search files
        $filesQuery = File::search($query);

        // Apply filters using query callback for database driver
        $filesQuery->query(function ($builder) use ($filters, $accessibleFolderIds) {
            // Always apply permission checks
            $builder->whereIn('folder_id', $accessibleFolderIds);

            // Apply additional filters if provided
            $this->applyFileFilters($builder, $filters);
        });

        // Search folders
        $foldersQuery = Folder::search($query);

        $foldersQuery->query(function ($builder) use ($filters, $accessibleFolderIds) {
            // Always apply permission checks
            $builder->whereIn('id', $accessibleFolderIds);

            // Apply additional filters if provided
            $this->applyFolderFilters($builder, $filters);
        });

        // Get results with pagination
        $files = $filesQuery->paginate($perPage);
        $folders = $foldersQuery->get(); // Get all folders (usually fewer than files)

        // Append expensive attributes only for files that will be displayed
        $files->getCollection()->each(fn ($file) => $file->append(['signed_url', 'thumbnail_url', 'can_write_by_user', 'can_delete_by_user']));

        // Get filter options for UI
        $filterOptions = $this->getFilterOptions($user);

        // Log search history
        $this->logSearchHistory($user, $query, $filters, $files->total() + $folders->count());

        return [
            'files' => $files,
            'folders' => $folders,
            'filter_options' => $filterOptions,
            'total_results' => $files->total() + $folders->count(),
        ];
    }

    /**
     * Apply file-specific filters to the query builder
     */
    protected function applyFileFilters($builder, array $filters): void
    {
        // Apply common filters
        $this->applyCommonFilters($builder, $filters);

        // File type filter
        if (! empty($filters['file_types'])) {
            $builder->whereIn('extension', $filters['file_types']);
        }

        // Size filter
        if (! empty($filters['min_size'])) {
            $builder->where('size', '>=', $filters['min_size'] * 1024 * 1024); // Convert MB to bytes
        }
        if (! empty($filters['max_size'])) {
            $builder->where('size', '<=', $filters['max_size'] * 1024 * 1024);
        }

        // Folder filter
        if (! empty($filters['folder_id'])) {
            $builder->where('folder_id', $filters['folder_id']);
        }
    }

    /**
     * Apply folder-specific filters to the query builder
     */
    protected function applyFolderFilters($builder, array $filters): void
    {
        // Apply common filters
        $this->applyCommonFilters($builder, $filters);

        // Parent folder filter
        if (! empty($filters['parent_id'])) {
            $builder->where('parent_id', $filters['parent_id']);
        }
    }

    /**
     * Apply common filters that work for both files and folders
     */
    protected function applyCommonFilters($builder, array $filters): void
    {
        // Date range filter
        if (! empty($filters['date_from'])) {
            $builder->where('created_at', '>=', $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $builder->where('created_at', '<=', $filters['date_to']);
        }

        // Owner filter
        if (! empty($filters['owner_id'])) {
            $builder->where('owner_id', $filters['owner_id']);
        }
    }

    protected function getFilterOptions(User $user): array
    {
        // Cache filter options for 5 minutes per user
        $cacheKey = 'search_filter_options_'.$user->id;

        return Cache::remember($cacheKey, 300, function () use ($user) {
            $accessibleFolders = GetAllAccessibleFolders::run($user)->pluck('id');

            // Get unique owner IDs from accessible files and folders
            $fileOwnerIds = File::whereIn('folder_id', $accessibleFolders)
                ->distinct()
                ->pluck('owner_id');

            $folderOwnerIds = Folder::whereIn('id', $accessibleFolders)
                ->distinct()
                ->pluck('owner_id');

            $ownerIds = $fileOwnerIds->merge($folderOwnerIds)->unique();

            return [
                'file_types' => File::whereIn('folder_id', $accessibleFolders)
                    ->distinct()
                    ->pluck('extension')
                    ->filter()
                    ->sort()
                    ->values(),
                'owners' => User::whereIn('id', $ownerIds)->select('id', 'name')->get(),
                'tags' => collect(), // Implement if tags are needed
            ];
        });
    }

    protected function logSearchHistory(User $user, string $query, array $filters, int $resultCount): void
    {
        // Only log non-empty searches
        if (empty(trim($query))) {
            return;
        }

        SearchHistory::create([
            'user_id' => $user->id,
            'query' => $query,
            'filters' => $filters,
            'result_count' => $resultCount,
        ]);
    }
}
