<?php

namespace App\Actions\Survey;

use App\Models\Enums\SurveyResponseStatus;
use App\Models\Survey;
use App\Models\SurveyUserResponse;
use App\Models\User;
use Lorisleiva\Actions\Concerns\AsAction;

class GetActiveSurveyForUser
{
    use AsAction;

    public function handle(User $user): ?Survey
    {
        $activeSurveys = Survey::active()->with('userResponses')->get();

        foreach ($activeSurveys as $survey) {
            if ($this->shouldShowSurvey($survey, $user)) {
                return $survey;
            }
        }

        return null;
    }

    private function shouldShowSurvey(Survey $survey, User $user): bool
    {
        if (! GetTargetedUsers::make()->isUserTargeted($survey, $user)) {
            return false;
        }

        $response = SurveyUserResponse::firstOrCreate(
            ['survey_id' => $survey->id, 'user_id' => $user->id],
            ['status' => SurveyResponseStatus::Pending, 'display_count' => 0]
        );

        return $response->shouldShowPopup($survey->max_displays);
    }

    public function getUserResponse(Survey $survey, User $user): SurveyUserResponse
    {
        return SurveyUserResponse::firstOrCreate(
            ['survey_id' => $survey->id, 'user_id' => $user->id],
            ['status' => SurveyResponseStatus::Pending, 'display_count' => 0]
        );
    }
}
