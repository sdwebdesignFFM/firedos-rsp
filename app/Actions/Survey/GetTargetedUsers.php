<?php

namespace App\Actions\Survey;

use App\Models\Survey;
use App\Models\User;
use Illuminate\Support\Collection;
use Lorisleiva\Actions\Concerns\AsAction;

class GetTargetedUsers
{
    use AsAction;

    public function handle(Survey $survey): Collection
    {
        $userIds = collect();

        $directUserIds = $survey->targetUsers()->pluck('users.id');
        $userIds = $userIds->merge($directUserIds);

        $groupUserIds = $survey->targetGroups()
            ->with('users')
            ->get()
            ->flatMap(fn ($group) => $group->users->pluck('id'));
        $userIds = $userIds->merge($groupUserIds);

        $organizationUserIds = $survey->targetOrganizations()
            ->with('users')
            ->get()
            ->flatMap(fn ($organization) => $organization->users->pluck('id'));
        $userIds = $userIds->merge($organizationUserIds);

        return User::whereIn('id', $userIds->unique())->get();
    }

    public function isUserTargeted(Survey $survey, User $user): bool
    {
        if ($survey->targetUsers()->where('users.id', $user->id)->exists()) {
            return true;
        }

        $userGroupIds = $user->groups()->pluck('groups.id');
        if ($survey->targetGroups()->whereIn('groups.id', $userGroupIds)->exists()) {
            return true;
        }

        if ($user->organization_id && $survey->targetOrganizations()
            ->where('organizations.id', $user->organization_id)
            ->exists()) {
            return true;
        }

        return false;
    }
}
