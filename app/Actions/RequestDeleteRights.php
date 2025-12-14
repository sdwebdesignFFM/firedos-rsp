<?php

namespace App\Actions;

use App\Models\Enums\SharePermissionType;
use App\Models\Folder;
use App\Models\User;
use App\Notifications\DeleteRightsRequestNotification;
use Lorisleiva\Actions\Concerns\AsAction;

class RequestDeleteRights
{
    use AsAction;

    public function handle(Folder $folder, User $requester): void
    {
        $recipients = $this->getRecipients($folder, $requester);

        foreach ($recipients as $recipient) {
            $recipient->notify(new DeleteRightsRequestNotification($folder, $requester));
        }
    }

    /**
     * @return \Illuminate\Support\Collection<int, User>
     */
    private function getRecipients(Folder $folder, User $requester): \Illuminate\Support\Collection
    {
        $recipients = collect([$folder->owner]);

        $deleteShares = $folder->shares()
            ->where('permission', SharePermissionType::DELETE)
            ->with(['sharedWithUser', 'sharedWithGroup.users'])
            ->get();

        // Add users with direct delete shares
        $directUsers = $deleteShares
            ->whereNotNull('shared_with_id')
            ->pluck('sharedWithUser');

        // Add users from groups with delete shares
        $groupUsers = $deleteShares
            ->whereNotNull('group_id')
            ->flatMap(fn ($share) => $share->sharedWithGroup->users);

        return $recipients
            ->merge($directUsers)
            ->merge($groupUsers)
            ->filter()
            ->unique('id')
            ->reject(fn ($user) => $user->id === $requester->id);
    }
}
