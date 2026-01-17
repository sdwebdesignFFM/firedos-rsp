<?php

namespace App\Actions\Survey;

use App\Events\SurveyCompleted;
use App\Models\Enums\SurveyResponseStatus;
use App\Models\Survey;
use App\Models\SurveyUserResponse;
use App\Models\User;
use Lorisleiva\Actions\Concerns\AsAction;

class ProcessSurveyWebhook
{
    use AsAction;

    public function handle(string $userEmail, ?int $surveyId = null, ?string $formsUrl = null): array
    {
        $survey = $this->findSurvey($surveyId, $formsUrl);

        if (! $survey) {
            return ['success' => false, 'error' => 'Survey not found'];
        }

        $user = User::where('email', $userEmail)->first();

        if (! $user) {
            return ['success' => false, 'error' => 'User not found'];
        }

        $this->markAsCompleted($survey, $user);
        event(new SurveyCompleted($survey, $user));

        return ['success' => true];
    }

    private function findSurvey(?int $surveyId, ?string $formsUrl): ?Survey
    {
        if ($surveyId) {
            return Survey::find($surveyId);
        }

        if (! $formsUrl) {
            return null;
        }

        $survey = Survey::where('forms_url', $formsUrl)->first();
        if ($survey) {
            return $survey;
        }

        $formId = $this->extractFormId($formsUrl);
        if ($formId) {
            return Survey::where('forms_url', 'LIKE', '%'.$formId.'%')->first();
        }

        return null;
    }

    private function extractFormId(string $url): ?string
    {
        if (preg_match('/[?&]id=([^&]+)/', $url, $matches)) {
            return $matches[1];
        }

        $urlParts = parse_url($url);
        if (isset($urlParts['query'])) {
            parse_str($urlParts['query'], $queryParams);
            if (isset($queryParams['id'])) {
                return $queryParams['id'];
            }
        }

        return null;
    }

    private function markAsCompleted(Survey $survey, User $user): void
    {
        $response = SurveyUserResponse::where('survey_id', $survey->id)
            ->where('user_id', $user->id)
            ->first();

        if ($response) {
            $response->update([
                'status' => SurveyResponseStatus::Participated,
                'completed_at' => now(),
            ]);
        } else {
            SurveyUserResponse::create([
                'survey_id' => $survey->id,
                'user_id' => $user->id,
                'status' => SurveyResponseStatus::Participated,
                'completed_at' => now(),
            ]);
        }
    }
}
