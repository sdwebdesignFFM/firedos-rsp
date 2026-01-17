<?php

namespace App\Actions\Survey;

use App\Models\Survey;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateSurvey
{
    use AsAction;

    public function handle(Survey $survey, array $data): Survey
    {
        $survey->update([
            'title' => $data['title'] ?? $survey->title,
            'description' => $data['description'] ?? $survey->description,
            'forms_url' => $data['forms_url'] ?? $survey->forms_url,
            'token_question_id' => array_key_exists('token_question_id', $data) ? $data['token_question_id'] : $survey->token_question_id,
            'starts_at' => $data['starts_at'] ?? $survey->starts_at,
            'ends_at' => $data['ends_at'] ?? $survey->ends_at,
            'max_displays' => $data['max_displays'] ?? $survey->max_displays,
            'is_active' => $data['is_active'] ?? $survey->is_active,
        ]);

        $this->syncTargets($survey, $data);

        return $survey->load(['targetUsers', 'targetGroups', 'targetOrganizations']);
    }

    private function syncTargets(Survey $survey, array $data): void
    {
        if (array_key_exists('target_users', $data) || array_key_exists('user_ids', $data)) {
            $userIds = $data['target_users'] ?? $data['user_ids'] ?? [];
            $survey->targetUsers()->sync($userIds);
        }

        if (array_key_exists('target_groups', $data) || array_key_exists('group_ids', $data)) {
            $groupIds = $data['target_groups'] ?? $data['group_ids'] ?? [];
            $survey->targetGroups()->sync($groupIds);
        }

        if (array_key_exists('target_organizations', $data) || array_key_exists('organization_ids', $data)) {
            $organizationIds = $data['target_organizations'] ?? $data['organization_ids'] ?? [];
            $survey->targetOrganizations()->sync($organizationIds);
        }
    }
}
