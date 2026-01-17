<?php

namespace App\Http\Controllers;

use App\Actions\Survey\CheckSurveyCompletion;
use App\Models\Survey;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckSurveyCompletionController extends Controller
{
    public function __invoke(Request $request, Survey $survey): JsonResponse
    {
        $user = $request->user();

        $completed = CheckSurveyCompletion::run($survey, $user);

        return response()->json([
            'completed' => $completed,
        ]);
    }
}
