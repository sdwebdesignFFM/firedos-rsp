<?php

namespace App\Actions\Survey;

use App\Models\Survey;
use App\Models\User;
use Illuminate\Support\Collection;
use Lorisleiva\Actions\Concerns\AsAction;

class GetTargetedUsers
{
    use AsAction;

    /**
     * Get all targeted users for a survey with deduplication.
     * Collects users from direct targets, groups, and organizations.
     */
    public function handle(Survey $survey): Collection
    {
        $userIds = collect();

        // Direct user targets
        $directUserIds = $survey->targetUsers()->pluck('users.id');
        $userIds = $userIds->merge($directUserIds);

        // Users from targeted groups
        $groupUserIds = $survey->targetGroups()
            ->with('users')
            ->get()
            ->flatMap(fn ($group) => $group->users->pluck('id'));
        $userIds = $userIds->merge($groupUserIds);

        // Users from targeted organizations
        $organizationUserIds = $survey->targetOrganizations()
            ->with('users')
            ->get()
            ->flatMap(fn ($organization) => $organization->users->pluck('id'));
        $userIds = $userIds->merge($organizationUserIds);

        // Deduplicate and return users
        return User::whereIn('id', $userIds->unique())->get();
    }

    /**
     * Check if a specific user is targeted by the survey.
     */
    public function isUserTargeted(Survey $survey, User $user): bool
    {
        // Check direct user target
        if ($survey->targetUsers()->where('users.id', $user->id)->exists()) {
            return true;
        }

        // Check group membership
        $userGroupIds = $user->groups()->pluck('groups.id');
        if ($survey->targetGroups()->whereIn('groups.id', $userGroupIds)->exists()) {
            return true;
        }

        // Check organization
        if ($user->organization_id && $survey->targetOrganizations()
            ->where('organizations.id', $user->organization_id)
            ->exists()) {
            return true;
        }

        return false;
    }
}
