<?php

namespace App\Http\Controllers;

use App\Actions\Survey\GetActiveSurveyForUser;
use App\Actions\Survey\RecordSurveyResponse;
use App\Http\Resources\SurveyPopupResource;
use App\Models\Survey;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SurveyResponseController extends Controller
{
    public function active(Request $request): JsonResponse
    {
        $user = $request->user();
        $survey = GetActiveSurveyForUser::run($user);

        if (! $survey) {
            return response()->json(['data' => null]);
        }

        $survey->load(['userResponses' => fn ($query) => $query->where('user_id', $user->id)]);

        return response()->json([
            'data' => SurveyPopupResource::make($survey),
        ]);
    }

    public function respond(Request $request, Survey $survey): JsonResponse
    {
        $request->validate([
            'action' => 'required|string|in:participate,participated,decline,declined,remind_later',
        ]);

        $response = RecordSurveyResponse::run(
            $survey,
            $request->user(),
            $request->action
        );

        $data = [
            'message' => 'Response recorded successfully',
            'status' => $response->status->value,
        ];

        if ($request->action === 'participate' && $response->completion_token) {
            $data['completion_token'] = $response->completion_token;
        }

        return response()->json($data);
    }
}
