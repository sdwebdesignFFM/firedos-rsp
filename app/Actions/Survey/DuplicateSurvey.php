<?php

namespace App\Actions\Survey;

use App\Models\Survey;
use App\Models\User;
use Lorisleiva\Actions\Concerns\AsAction;

class DuplicateSurvey
{
    use AsAction;

    public function handle(Survey $survey, User $user): Survey
    {
        $newSurvey = Survey::create([
            'title' => $survey->title.' (Copy)',
            'description' => $survey->description,
            'forms_url' => $survey->forms_url,
            'starts_at' => now(),
            'ends_at' => now()->addWeek(),
            'max_displays' => $survey->max_displays,
            'is_active' => false,
            'created_by' => $user->id,
        ]);

        // Copy targets
        foreach ($survey->targetUsers as $targetUser) {
            $newSurvey->targetUsers()->attach($targetUser->id);
        }

        foreach ($survey->targetGroups as $group) {
            $newSurvey->targetGroups()->attach($group->id);
        }

        foreach ($survey->targetOrganizations as $organization) {
            $newSurvey->targetOrganizations()->attach($organization->id);
        }

        return $newSurvey->load(['targetUsers', 'targetGroups', 'targetOrganizations']);
    }
}
