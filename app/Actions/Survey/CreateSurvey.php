<?php

namespace App\Actions\Survey;

use App\Models\Survey;
use App\Models\User;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateSurvey
{
    use AsAction;

    public function handle(array $data, User $creator): Survey
    {
        $survey = Survey::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'forms_url' => $data['forms_url'],
            'token_question_id' => $data['token_question_id'] ?? null,
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'],
            'max_displays' => $data['max_displays'] ?? 3,
            'is_active' => $data['is_active'] ?? true,
            'created_by' => $creator->id,
        ]);

        $this->syncTargets($survey, $data);

        return $survey->load(['targetUsers', 'targetGroups', 'targetOrganizations']);
    }

    private function syncTargets(Survey $survey, array $data): void
    {
        $userIds = $data['target_users'] ?? $data['user_ids'] ?? [];
        if (is_array($userIds) && count($userIds) > 0) {
            $survey->targetUsers()->sync($userIds);
        }

        $groupIds = $data['target_groups'] ?? $data['group_ids'] ?? [];
        if (is_array($groupIds) && count($groupIds) > 0) {
            $survey->targetGroups()->sync($groupIds);
        }

        $organizationIds = $data['target_organizations'] ?? $data['organization_ids'] ?? [];
        if (is_array($organizationIds) && count($organizationIds) > 0) {
            $survey->targetOrganizations()->sync($organizationIds);
        }
    }
}
