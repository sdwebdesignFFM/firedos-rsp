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

    /**
     * Get the first active survey that should be shown to the user.
     * Returns null if no survey should be displayed.
     */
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
        // Check if user is in target group
        if (! GetTargetedUsers::make()->isUserTargeted($survey, $user)) {
            return false;
        }

        // Get or create user response
        $response = SurveyUserResponse::firstOrCreate(
            ['survey_id' => $survey->id, 'user_id' => $user->id],
            ['status' => SurveyResponseStatus::Pending, 'display_count' => 0]
        );

        // Check if should show based on response status
        return $response->shouldShowPopup($survey->max_displays);
    }

    /**
     * Get the user's response for a survey, creating one if needed.
     */
    public function getUserResponse(Survey $survey, User $user): SurveyUserResponse
    {
        return SurveyUserResponse::firstOrCreate(
            ['survey_id' => $survey->id, 'user_id' => $user->id],
            ['status' => SurveyResponseStatus::Pending, 'display_count' => 0]
        );
    }
}
