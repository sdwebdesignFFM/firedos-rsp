<?php

namespace App\Http\Controllers;

use App\Models\Enums\SurveyResponseStatus;
use App\Models\Survey;
use App\Models\SurveyUserResponse;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SurveyWebhookController extends Controller
{
    public function completed(Request $request): JsonResponse
    {
        // Validate webhook token
        $token = $request->header('X-Survey-Token');
        $expectedToken = config('services.survey.webhook_token');

        if (! $token || $token !== $expectedToken) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'survey_id' => 'required|exists:surveys,id',
            'user_email' => 'required|email',
        ]);

        $survey = Survey::find($request->survey_id);
        $user = User::where('email', $request->user_email)->first();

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
        } else {
            SurveyUserResponse::create([
                'survey_id' => $survey->id,
                'user_id' => $user->id,
                'status' => SurveyResponseStatus::Participated,
                'completed_at' => now(),
            ]);
        }

        return response()->json(['message' => 'Survey completion recorded']);
    }
}
