<?php

namespace App\Actions;

use App\Mail\FileSharedExternalMail;
use App\Models\ExternalUser;
use App\Models\File;
use App\Models\Folder;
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
        ?string $message
    ): Collection {
        $shares = collect();

        foreach ($userShares as $user) {
            $this->createUserShare($shareable, $user, $shares, $message);
        }

        foreach ($groupShares as $group) {
            $this->createGroupShare($shareable, $group, $shares);
        }

        $this->removeUnassignedShares($shareable, $shares);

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
        ?string $message
    ): void {
        $externalUser = $this->createExternalUser($user);

        $shares->push($shareable->shares()->updateOrCreate(
            [
                'owner_id' => $shareable->owner_id,
                'shared_with_id' => $user['internal_user_id'] ?? null,
                'external_user_id' => $externalUser?->id ?? null,
            ],
            [
                'permission' => $user['permission'],
            ]
        ));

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
        Collection $shares
    ): void {
        $shares->push($shareable->shares()->updateOrCreate(
            [
                'owner_id' => $shareable->owner_id,
                'group_id' => $group['group_id'],
            ],
            [
                'permission' => $group['permission'],
            ]
        ));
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

    public function alreadySharedWith()
    {
    }
}
