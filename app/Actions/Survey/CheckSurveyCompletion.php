<?php

namespace App\Actions\Survey;

use App\Models\Survey;
use App\Models\SurveyUserResponse;
use App\Models\User;
use App\Services\MicrosoftGraphService;
use Lorisleiva\Actions\Concerns\AsAction;

class CheckSurveyCompletion
{
    use AsAction;

    public function __construct(
        private MicrosoftGraphService $graphService
    ) {}

    public function handle(Survey $survey, User $user): bool
    {
        if (! config('services.azure.tenant_id') || ! config('services.azure.client_id')) {
            return false;
        }

        if (! config('services.survey.sharepoint_site_id') || ! config('services.survey.sharepoint_list_id')) {
            return false;
        }

        $response = SurveyUserResponse::where('survey_id', $survey->id)
            ->where('user_id', $user->id)
            ->first();

        if (! $response || ! $response->completion_token) {
            return false;
        }

        try {
            $exists = $this->graphService->checkSurveyResponseExistsByToken(
                $response->completion_token
            );

            if ($exists) {
                RecordSurveyResponse::run($survey, $user, 'participated');

                return true;
            }
        } catch (\Exception $e) {
            report($e);

            return false;
        }

        return false;
    }
}
