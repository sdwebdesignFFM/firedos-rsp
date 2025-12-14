<?php

namespace App\Actions;

use App\Mail\FileSharedExternalMail;
use App\Models\ExternalUser;
use App\Models\File;
use App\Models\Folder;
use App\Models\Group;
use App\Models\Share;
use App\Models\User;
use App\Notifications\FileSharedInternalNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateOrUpdateShares
{
    use AsAction;

    public function handle(
        Folder|File $shareable,
        array $userShares,
        array $groupShares,
        User $sharedBy,
        ?string $message,
        bool $withNotifications = true,
        bool $isRecursiveShare = false
    ): Collection {
        // Use batched approach for folders to optimize recursive sharing
        if ($shareable instanceof Folder && ! $isRecursiveShare) {
            return $this->handleBatchedFolderSharing(
                folder: $shareable,
                userShares: $userShares,
                groupShares: $groupShares,
                sharedBy: $sharedBy,
                message: $message,
                withNotifications: $withNotifications
            );
        }

        // For files and recursive shares, use original logic
        return $this->handleSingleShareable(
            shareable: $shareable,
            userShares: $userShares,
            groupShares: $groupShares,
            sharedBy: $sharedBy,
            message: $message,
            withNotifications: $withNotifications && ! $isRecursiveShare,
            isRecursiveShare: $isRecursiveShare
        );
    }

    private function handleBatchedFolderSharing(
        Folder $folder,
        array $userShares,
        array $groupShares,
        User $sharedBy,
        ?string $message,
        bool $withNotifications
    ): Collection {
        return DB::transaction(function () use ($folder, $userShares, $groupShares, $sharedBy, $message, $withNotifications) {
            // Step 1: Collect all descendant folders and files efficiently
            $descendantFolders = $folder->descendants()->get();
            $allFolders = collect([$folder])->merge($descendantFolders);

            $allFiles = File::whereIn('folder_id', $allFolders->pluck('id'))->get();
            $allShareables = $allFolders->merge($allFiles);

            // Step 2: Prepare external users upfront
            [$externalUserMap, $newExternalEmails] = $this->prepareExternalUsers($userShares);

            // Step 3: Collect all existing shares for these shareables
            $existingShares = $this->loadExistingShares($allShareables);

            // Step 4: Build share records to create/update
            $sharesToInsert = [];
            $newlyCreatedUserIds = [];
            $newlyCreatedGroupIds = [];

            foreach ($allShareables as $shareable) {
                $isRootShareable = $shareable->id === $folder->id;

                foreach ($userShares as $user) {
                    $shareData = $this->buildUserShareData(
                        shareable: $shareable,
                        user: $user,
                        externalUserMap: $externalUserMap
                    );

                    $existingShare = $this->findExistingShare($existingShares, $shareData);

                    if ($existingShare) {
                        // Update permission if changed
                        if ($existingShare->permission->value !== $user['permission']) {
                            $existingShare->permission = $user['permission'];
                            $existingShare->save();
                        }
                    } else {
                        $sharesToInsert[] = array_merge($shareData, [
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        if ($isRootShareable && isset($user['internal_user_id'])) {
                            $newlyCreatedUserIds[] = $user['internal_user_id'];
                        }
                    }
                }

                foreach ($groupShares as $group) {
                    $shareData = $this->buildGroupShareData(
                        shareable: $shareable,
                        group: $group
                    );

                    $existingShare = $this->findExistingShare($existingShares, $shareData);

                    if ($existingShare) {
                        if ($existingShare->permission->value !== $group['permission']) {
                            $existingShare->permission = $group['permission'];
                            $existingShare->save();
                        }
                    } else {
                        $sharesToInsert[] = array_merge($shareData, [
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        if ($isRootShareable) {
                            $newlyCreatedGroupIds[] = $group['group_id'];
                        }
                    }
                }
            }

            // Step 5: Batch insert new shares
            if (! empty($sharesToInsert)) {
                $this->batchInsertShares($sharesToInsert);
            }

            // Step 6: Remove unassigned shares from root folder and all descendants
            $this->removeUnassignedSharesBatchedForAll(
                allShareables: $allShareables,
                folder: $folder,
                userShares: $userShares,
                groupShares: $groupShares,
                externalUserMap: $externalUserMap
            );

            // Reload created shares for root folder after cleanup
            $createdShares = $folder->shares()->get();

            // Step 7: Send notifications (only for root folder)
            if ($withNotifications) {
                $this->sendNotificationsBatched(
                    folder: $folder,
                    userShares: $userShares,
                    groupShares: $groupShares,
                    newlyCreatedUserIds: $newlyCreatedUserIds,
                    newlyCreatedGroupIds: $newlyCreatedGroupIds,
                    newExternalEmails: $newExternalEmails,
                    externalUserMap: $externalUserMap,
                    sharedBy: $sharedBy,
                    message: $message
                );
            }

            return $createdShares;
        });
    }

    private function handleSingleShareable(
        Folder|File $shareable,
        array $userShares,
        array $groupShares,
        User $sharedBy,
        ?string $message,
        bool $withNotifications,
        bool $isRecursiveShare
    ): Collection {
        $shares = collect();

        foreach ($userShares as $user) {
            $this->createUserShare(
                shareable: $shareable,
                user: $user,
                shares: $shares,
                sharedBy: $sharedBy,
                message: $message,
                withNotifications: $withNotifications
            );
        }

        foreach ($groupShares as $group) {
            $this->createGroupShare(
                shareable: $shareable,
                group: $group,
                shares: $shares,
                sharedBy: $sharedBy,
                message: $message,
                withNotifications: $withNotifications
            );
        }

        // share all files within the folder
        if ($shareable instanceof Folder) {
            $shareable->files->each(function ($file) use ($userShares, $groupShares, $message, $sharedBy) {
                $this->handle(
                    shareable: $file,
                    userShares: $userShares,
                    groupShares: $groupShares,
                    sharedBy: $sharedBy,
                    message: $message,
                    withNotifications: false,
                    isRecursiveShare: true
                );
            });
        }

        $this->removeUnassignedShares($shareable, $shares);

        if ($shareable instanceof Folder) {
            $this->shareSubfolders(
                folder: $shareable,
                userShares: $userShares,
                groupShares: $groupShares,
                sharedBy: $sharedBy,
                message: $message,
            );
        }

        return $shares;
    }

    private function removeUnassignedShares(Folder|File $shareable, Collection $shares): void
    {
        // if the folder was created in this request life cycle, the inherited shares have to be merged to prevent them from being deleted
        if ($shareable instanceof Folder && $shareable->wasRecentlyCreated) {
            $shares = $shares->merge($shareable->shares()->get());
        }

        if ($shares->isEmpty()) {
            $shareable->shares()->delete();

            return;
        }
        $shareable->shares()
            ->whereNotIn(
                'id',
                $shares->pluck('id')
            )
            ->delete();
    }

    private function createUserShare(
        Folder|File $shareable,
        array $user,
        Collection $shares,
        User $sharedBy,
        ?string $message,
        bool $withNotifications
    ): void {
        $externalUser = $this->createExternalUser($user);

        $shares->push($share = $shareable->shares()->updateOrCreate(
            [
                'owner_id' => $shareable->owner_id,
                'shared_with_id' => $user['internal_user_id'] ?? null,
                'external_user_id' => $externalUser?->id ?? null,
            ],
            [
                'permission' => $user['permission'],
            ]
        ));

        if (! $withNotifications) {
            return;
        }

        if (isset($user['internal_user_id']) && ! is_null($user['internal_user_id']) && $share->wasRecentlyCreated) {
            User::find($user['internal_user_id'])
                ->notify(new FileSharedInternalNotification(
                    shareable: $shareable,
                    sharedBy: $sharedBy,
                    message: $message,
                ));
        }

        if (! is_null($externalUser) && $externalUser->wasRecentlyCreated) {
            Mail::to($externalUser->email)->send(new FileSharedExternalMail(
                shareable: $shareable,
                sharedBy: $sharedBy,
                signedUrl: $externalUser->createSignedUrl(),
                message: $message,
            ));
        }
    }

    private function createGroupShare(
        Folder|File $shareable,
        array $group,
        Collection $shares,
        User $sharedBy,
        ?string $message,
        bool $withNotifications
    ): void {
        $shares->push($share = $shareable->shares()->updateOrCreate(
            [
                'owner_id' => $shareable->owner_id,
                'group_id' => $group['group_id'],
            ],
            [
                'permission' => $group['permission'],
            ]
        ));

        if (! $share->wasRecentlyCreated) {
            return;
        }

        if (! $withNotifications) {
            return;
        }

        Group::find($group['group_id'])
            ->users()
            ->each(fn ($user) => $user->notify(new FileSharedInternalNotification(
                shareable: $shareable,
                sharedBy: $sharedBy,
                message: $message,
            )));
    }

    private function createExternalUser(array $user): ?ExternalUser
    {
        if (! isset($user['external_email']) || isset($user['internal_user_id'])) {
            return null;
        }

        return ExternalUser::firstOrCreate(
            ['email' => $user['external_email']],
        );
    }

    private function shareSubfolders(
        Folder $folder,
        array $userShares,
        array $groupShares,
        User $sharedBy,
        ?string $message,
    ): void {
        $folder->children
            ->each(function ($child) use ($userShares, $groupShares, $message, $sharedBy) {
                $this->handle(
                    shareable: $child,
                    userShares: $userShares,
                    groupShares: $groupShares,
                    sharedBy: $sharedBy,
                    message: $message,
                    withNotifications: false,
                    isRecursiveShare: true
                );
            });
    }

    /**
     * Prepare external users upfront to avoid N+1 queries
     * Returns [externalUserMap, newExternalEmails]
     */
    private function prepareExternalUsers(array $userShares): array
    {
        $externalEmails = collect($userShares)
            ->filter(fn ($user) => isset($user['external_email']) && ! isset($user['internal_user_id']))
            ->pluck('external_email')
            ->unique()
            ->toArray();

        if (empty($externalEmails)) {
            return [[], []];
        }

        $existingExternalUsers = ExternalUser::whereIn('email', $externalEmails)->get()->keyBy('email');

        $newExternalUsers = collect($externalEmails)
            ->diff($existingExternalUsers->keys())
            ->map(fn ($email) => [
                'email' => $email,
                'created_at' => now(),
                'updated_at' => now(),
            ])
            ->toArray();

        $newExternalEmails = collect($newExternalUsers)->pluck('email')->toArray();

        if (! empty($newExternalUsers)) {
            ExternalUser::insert($newExternalUsers);
            $existingExternalUsers = ExternalUser::whereIn('email', $externalEmails)->get()->keyBy('email');
        }

        // Return array of model objects keyed by email, not plain arrays, plus list of newly created emails
        return [$existingExternalUsers->all(), $newExternalEmails];
    }

    /**
     * Load all existing shares for the given shareables
     */
    private function loadExistingShares(Collection $shareables): Collection
    {
        $folderIds = $shareables->filter(fn ($s) => $s instanceof Folder)->pluck('id')->toArray();
        $fileIds = $shareables->filter(fn ($s) => $s instanceof File)->pluck('id')->toArray();

        $shares = collect();

        if (! empty($folderIds)) {
            $shares = $shares->merge(
                Share::where('shareable_type', (new Folder)->getMorphClass())
                    ->whereIn('shareable_id', $folderIds)
                    ->get()
            );
        }

        if (! empty($fileIds)) {
            $shares = $shares->merge(
                Share::where('shareable_type', (new File)->getMorphClass())
                    ->whereIn('shareable_id', $fileIds)
                    ->get()
            );
        }

        return $shares;
    }

    /**
     * Build share data for a user share
     */
    private function buildUserShareData(
        Folder|File $shareable,
        array $user,
        array $externalUserMap
    ): array {
        $externalUser = null;
        if (isset($user['external_email']) && ! isset($user['internal_user_id'])) {
            $externalUser = $externalUserMap[$user['external_email']] ?? null;
        }

        $data = [
            'shareable_id' => $shareable->id,
            'shareable_type' => $shareable->getMorphClass(),
            'owner_id' => $shareable->owner_id,
            'shared_with_id' => $user['internal_user_id'] ?? null,
            'external_user_id' => $externalUser?->id ?? null,
            'group_id' => null,
            'permission' => $user['permission'],
            'token' => null,
            'expires_at' => null,
        ];

        return $data;
    }

    /**
     * Build share data for a group share
     */
    private function buildGroupShareData(
        Folder|File $shareable,
        array $group
    ): array {
        return [
            'shareable_id' => $shareable->id,
            'shareable_type' => $shareable->getMorphClass(),
            'owner_id' => $shareable->owner_id,
            'shared_with_id' => null,
            'external_user_id' => null,
            'group_id' => $group['group_id'],
            'permission' => $group['permission'],
            'token' => null,
            'expires_at' => null,
        ];
    }

    /**
     * Find an existing share matching the given share data
     */
    private function findExistingShare(Collection $existingShares, array $shareData): ?Share
    {
        return $existingShares->first(function ($share) use ($shareData) {
            // Cast nullable foreign key IDs to int for type-safe comparison
            // (HTTP request sends strings, Eloquent has int/null)
            return $share->shareable_id === $shareData['shareable_id']
                && $share->shareable_type === $shareData['shareable_type']
                && $share->owner_id === $shareData['owner_id']
                && (int) $share->shared_with_id === (int) ($shareData['shared_with_id'] ?? 0)
                && (int) $share->external_user_id === (int) ($shareData['external_user_id'] ?? 0)
                && (int) $share->group_id === (int) ($shareData['group_id'] ?? 0);
        });
    }

    /**
     * Batch insert shares using chunking for large datasets
     */
    private function batchInsertShares(array $shares): void
    {
        // Insert in chunks of 500 to avoid query size limits
        $chunks = array_chunk($shares, 500);

        foreach ($chunks as $chunk) {
            Share::insert($chunk);
        }
    }

    /**
     * Batch upsert shares (create new and update existing)
     */
    private function batchUpsertShares(array $shares): void
    {
        // Upsert in chunks of 500 to avoid query size limits
        $chunks = array_chunk($shares, 500);

        foreach ($chunks as $chunk) {
            Share::upsert(
                $chunk,
                // Unique keys to identify existing records
                ['shareable_type', 'shareable_id', 'owner_id', 'shared_with_id', 'external_user_id', 'group_id'],
                // Columns to update on conflict
                ['permission', 'updated_at']
            );
        }
    }

    /**
     * Remove unassigned shares from root folder (batched version)
     */
    private function removeUnassignedSharesBatched(Folder $folder, Collection $createdShares): void
    {
        // if the folder was created in this request life cycle, the inherited shares have to be merged
        if ($folder->wasRecentlyCreated) {
            $createdShares = $createdShares->merge($folder->shares()->get());
        }

        if ($createdShares->isEmpty()) {
            $folder->shares()->delete();

            return;
        }

        // Build recipient signatures for all desired shares
        // Format: "user:{id}" | "external:{id}" | "group:{id}"
        $desiredRecipients = $createdShares->map(function ($share) {
            if (is_object($share)) {
                if ($share->shared_with_id) {
                    return "user:{$share->shared_with_id}";
                }
                if ($share->external_user_id) {
                    return "external:{$share->external_user_id}";
                }
                if ($share->group_id) {
                    return "group:{$share->group_id}";
                }
            }

            return null;
        })->filter()->unique()->values();

        // Delete shares that don't match any desired recipient
        $folder->shares()->get()->each(function ($share) use ($desiredRecipients) {
            $signature = null;
            if ($share->shared_with_id) {
                $signature = "user:{$share->shared_with_id}";
            } elseif ($share->external_user_id) {
                $signature = "external:{$share->external_user_id}";
            } elseif ($share->group_id) {
                $signature = "group:{$share->group_id}";
            }

            if ($signature && ! $desiredRecipients->contains($signature)) {
                $share->delete();
            }
        });
    }

    /**
     * Remove unassigned shares from all shareables (root and descendants)
     */
    private function removeUnassignedSharesBatchedForAll(
        Collection $allShareables,
        Folder $folder,
        array $userShares,
        array $groupShares,
        array $externalUserMap
    ): void {
        // Build set of desired recipient signatures from request
        $desiredRecipients = collect();

        foreach ($userShares as $user) {
            if (isset($user['internal_user_id'])) {
                $desiredRecipients->push("user:{$user['internal_user_id']}");
            } elseif (isset($user['external_email'])) {
                $externalUser = $externalUserMap[$user['external_email']] ?? null;
                if ($externalUser) {
                    $desiredRecipients->push("external:{$externalUser->id}");
                }
            }
        }

        foreach ($groupShares as $group) {
            $desiredRecipients->push("group:{$group['group_id']}");
        }

        $desiredRecipients = $desiredRecipients->unique();

        // Special handling for root folder if it was recently created
        if ($folder->wasRecentlyCreated) {
            // Merge inherited shares into desired recipients to preserve them
            $folder->shares()->get()->each(function ($share) use ($desiredRecipients) {
                $signature = null;
                if ($share->shared_with_id) {
                    $signature = "user:{$share->shared_with_id}";
                } elseif ($share->external_user_id) {
                    $signature = "external:{$share->external_user_id}";
                } elseif ($share->group_id) {
                    $signature = "group:{$share->group_id}";
                }

                if ($signature && ! $desiredRecipients->contains($signature)) {
                    $desiredRecipients->push($signature);
                }
            });
        }

        // If no desired recipients, delete all shares
        if ($desiredRecipients->isEmpty()) {
            foreach ($allShareables as $shareable) {
                $shareable->shares()->delete();
            }

            return;
        }

        // Process all shareables
        foreach ($allShareables as $shareable) {
            // Delete shares that don't match any desired recipient
            $shareable->shares()->get()->each(function ($share) use ($desiredRecipients) {
                $signature = null;
                if ($share->shared_with_id) {
                    $signature = "user:{$share->shared_with_id}";
                } elseif ($share->external_user_id) {
                    $signature = "external:{$share->external_user_id}";
                } elseif ($share->group_id) {
                    $signature = "group:{$share->group_id}";
                }

                if ($signature && ! $desiredRecipients->contains($signature)) {
                    $share->delete();
                }
            });
        }
    }

    /**
     * Send notifications and emails in batched way
     */
    private function sendNotificationsBatched(
        Folder $folder,
        array $userShares,
        array $groupShares,
        array $newlyCreatedUserIds,
        array $newlyCreatedGroupIds,
        array $newExternalEmails,
        array $externalUserMap,
        User $sharedBy,
        ?string $message
    ): void {
        // Notify internal users (only newly created shares)
        foreach ($newlyCreatedUserIds as $userId) {
            User::find($userId)
                ->notify(new FileSharedInternalNotification(
                    shareable: $folder,
                    sharedBy: $sharedBy,
                    message: $message,
                ));
        }

        // Send emails to external users (only newly created)
        foreach ($newExternalEmails as $email) {
            $externalUser = $externalUserMap[$email] ?? null;

            if ($externalUser) {
                Mail::to($externalUser->email)->send(new FileSharedExternalMail(
                    shareable: $folder,
                    sharedBy: $sharedBy,
                    signedUrl: $externalUser->createSignedUrl(),
                    message: $message,
                ));
            }
        }

        // Notify group members (only newly created shares)
        foreach ($newlyCreatedGroupIds as $groupId) {
            Group::find($groupId)
                ->users()
                ->each(fn ($user) => $user->notify(new FileSharedInternalNotification(
                    shareable: $folder,
                    sharedBy: $sharedBy,
                    message: $message,
                )));
        }
    }
}
