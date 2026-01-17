<?php

namespace App\Http\Controllers;

use App\Actions\Survey\ProcessSurveyWebhook;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SurveyWebhookController extends Controller
{
    public function completed(Request $request): JsonResponse
    {
        if (! $this->validateToken($request)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'user_email' => 'required|email',
            'forms_url' => 'required_without:survey_id|string',
            'survey_id' => 'required_without:forms_url|exists:surveys,id',
        ]);

        $result = ProcessSurveyWebhook::run(
            $request->user_email,
            $request->survey_id,
            $request->forms_url
        );

        if (! $result['success']) {
            return response()->json(['error' => $result['error']], 404);
        }

        return response()->json(['message' => 'Survey completion recorded']);
    }

    private function validateToken(Request $request): bool
    {
        $token = $request->header('X-Survey-Token');
        $expectedToken = config('services.survey.webhook_token');

        return $token && $token === $expectedToken;
    }
}
