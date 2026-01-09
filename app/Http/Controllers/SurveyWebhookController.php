<?php

namespace App\Http\Controllers;

use App\Events\SurveyCompleted;
use App\Models\Enums\SurveyResponseStatus;
use App\Models\Survey;
use App\Models\SurveyUserResponse;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SurveyWebhookController extends Controller
{
    public function completed(Request $request): JsonResponse
    {
        Log::info('Survey webhook received', [
            'user_email' => $request->user_email,
            'forms_url' => $request->forms_url,
            'survey_id' => $request->survey_id,
        ]);

        // Validate webhook token
        $token = $request->header('X-Survey-Token');
        $expectedToken = config('services.survey.webhook_token');

        if (! $token || $token !== $expectedToken) {
            Log::warning('Survey webhook unauthorized', ['token_provided' => (bool) $token]);

            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'user_email' => 'required|email',
            'forms_url' => 'required_without:survey_id|string',
            'survey_id' => 'required_without:forms_url|exists:surveys,id',
        ]);

        // Find survey by ID or by forms_url
        $survey = $this->findSurvey($request);
        Log::info('Survey lookup result', ['found' => (bool) $survey, 'survey_id' => $survey?->id]);

        if (! $survey) {
            Log::warning('Survey not found for webhook');

            return response()->json(['error' => 'Survey not found'], 404);
        }

        $user = User::where('email', $request->user_email)->first();
        Log::info('User lookup result', ['found' => (bool) $user, 'user_id' => $user?->id]);

        if (! $user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $response = SurveyUserResponse::where('survey_id', $survey->id)
            ->where('user_id', $user->id)
            ->first();

        if ($response) {
            $response->update([
                'status' => SurveyResponseStatus::Participated,
                'completed_at' => now(),
            ]);
            Log::info('Updated existing survey response', ['response_id' => $response->id]);
        } else {
            $newResponse = SurveyUserResponse::create([
                'survey_id' => $survey->id,
                'user_id' => $user->id,
                'status' => SurveyResponseStatus::Participated,
                'completed_at' => now(),
            ]);
            Log::info('Created new survey response', ['response_id' => $newResponse->id]);
        }

        // Broadcast event to user so their popup closes automatically
        Log::info('Broadcasting SurveyCompleted event', ['survey_id' => $survey->id, 'user_id' => $user->id]);
        event(new SurveyCompleted($survey, $user));

        return response()->json(['message' => 'Survey completion recorded']);
    }

    private function findSurvey(Request $request): ?Survey
    {
        if ($request->survey_id) {
            return Survey::find($request->survey_id);
        }

        if ($request->forms_url) {
            // Extract the form ID from the URL and search for matching survey
            $formsUrl = $request->forms_url;

            // Try exact match first
            $survey = Survey::where('forms_url', $formsUrl)->first();
            if ($survey) {
                return $survey;
            }

            // Try to match by form ID (the unique part of the URL)
            // Forms URLs look like: https://forms.office.com/Pages/ResponsePage.aspx?id=FORM_ID
            if (preg_match('/[?&]id=([^&]+)/', $formsUrl, $matches)) {
                $formId = $matches[1];

                return Survey::where('forms_url', 'LIKE', '%'.$formId.'%')->first();
            }

            // Try matching by any significant part of the URL
            $urlParts = parse_url($formsUrl);
            if (isset($urlParts['query'])) {
                parse_str($urlParts['query'], $queryParams);
                if (isset($queryParams['id'])) {
                    return Survey::where('forms_url', 'LIKE', '%'.$queryParams['id'].'%')->first();
                }
            }
        }

        return null;
    }
}
