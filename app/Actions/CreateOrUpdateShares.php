<?php

namespace App\Actions;

use App\Mail\FileSharedExternalMail;
use App\Models\ExternalUser;
use App\Models\File;
use App\Models\Folder;
use App\Models\Group;
use App\Models\User;
use App\Notifications\FileSharedInternalNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateOrUpdateShares
{
    use AsAction;

    public function handle(
        Folder | File $shareable,
        array $userShares,
        array $groupShares,
        ?string $message,
        bool $withNotifications = true
    ): Collection {
        $shares = collect();

        foreach ($userShares as $user) {
            $this->createUserShare(
                shareable: $shareable,
                user: $user,
                shares: $shares,
                message: $message,
                withNotifications: $withNotifications
            );
        }

        foreach ($groupShares as $group) {
            $this->createGroupShare(
                shareable: $shareable,
                group: $group,
                shares: $shares,
                message: $message,
                withNotifications: $withNotifications
            );
        }

        // share all files within the folder
        if ($shareable instanceof Folder) {
            $shareable->files->each(function ($file) use ($userShares, $groupShares, $message, $withNotifications) {
                $this->handle(
                    shareable: $file,
                    userShares: $userShares,
                    groupShares: $groupShares,
                    message: $message,
                    withNotifications: $withNotifications
                );
            });
        }

        $this->removeUnassignedShares($shareable, $shares);

        if ($shareable instanceof Folder) {
            $this->shareSubfolders(
                folder: $shareable,
                userShares: $userShares,
                groupShares: $groupShares,
                message: $message,
            );
        }

        return $shares;
    }

    private function removeUnassignedShares(Folder | File $shareable, Collection $shares): void
    {
        $shareable->shares()
            ->whereNotIn('id', $shares->pluck('id'))
            ->delete();
    }

    private function createUserShare(
        Folder | File $shareable,
        array $user,
        Collection $shares,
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

        if (!$withNotifications) {
            return;
        }

        if (isset($user['internal_user_id']) && !is_null($user['internal_user_id']) && $share->wasRecentlyCreated) {
            User::find($user['internal_user_id'])
                ->notify(new FileSharedInternalNotification(
                    shareable: $shareable,
                    sharedBy: auth()->user(),
                    message: $message,
                ));
        }

        if (!is_null($externalUser) && $externalUser->wasRecentlyCreated) {
            Mail::to($externalUser->email)->send(new FileSharedExternalMail(
                shareable: $shareable,
                sharedBy: auth()->user(),
                signedUrl: $externalUser->createSignedUrl(),
                message: $message,
            ));
        }
    }

    private function createGroupShare(
        Folder | File $shareable,
        array $group,
        Collection $shares,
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

        if (!$share->wasRecentlyCreated) {
            return;
        }

        if (!$withNotifications) {
            return;
        }

        Group::find($group['group_id'])
            ->users()
            ->each(fn($user) => $user->notify(new FileSharedInternalNotification(
                shareable: $shareable,
                sharedBy: auth()->user(),
                message: $message,
            )));
    }

    private function createExternalUser(array $user): ExternalUser | null
    {
        if (!isset($user['external_email']) || isset($user['internal_user_id'])) {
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
        ?string $message,
    ): void {
        $folder->children
            ->each(function ($child) use ($userShares, $groupShares, $message) {
                $this->handle(
                    shareable: $child,
                    userShares: $userShares,
                    groupShares: $groupShares,
                    message: $message,
                    withNotifications: false
                );
            });
    }
}
