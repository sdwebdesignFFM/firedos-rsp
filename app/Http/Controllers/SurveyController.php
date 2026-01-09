<?php

namespace App\Http\Controllers;

use App\Actions\Survey\CreateSurvey;
use App\Actions\Survey\DeleteSurvey;
use App\Actions\Survey\DuplicateSurvey;
use App\Actions\Survey\GetTargetedUsers;
use App\Actions\Survey\UpdateSurvey;
use App\Http\Requests\StoreSurveyRequest;
use App\Http\Requests\UpdateSurveyRequest;
use App\Http\Resources\SurveyResource;
use App\Models\Enums\SurveyResponseStatus;
use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SurveyController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Survey::class);

        $surveys = Survey::query()
            ->with(['creator', 'targets', 'targetUsers', 'targetGroups', 'targetOrganizations'])
            ->withCount('userResponses')
            ->withCount([
                'userResponses as participated_count' => function ($query) {
                    $query->where('status', SurveyResponseStatus::Participated);
                },
            ])
            ->when($request->q, fn ($query, $q) => $query->where('title', 'like', "%{$q}%"))
            ->orderBy('created_at', 'desc')
            ->paginate($request->limit ?? 10);

        // Add targeted users count for each survey
        $surveys->getCollection()->transform(function ($survey) {
            $survey->targeted_users_count = GetTargetedUsers::run($survey)->count();

            return $survey;
        });

        return SurveyResource::collection($surveys);
    }

    public function store(StoreSurveyRequest $request): SurveyResource
    {
        $survey = CreateSurvey::run($request->validated(), $request->user());

        return SurveyResource::make($survey);
    }

    public function show(Survey $survey): SurveyResource
    {
        $this->authorize('view', $survey);

        $survey->load(['creator', 'targetUsers', 'targetGroups', 'targetOrganizations']);

        return SurveyResource::make($survey);
    }

    public function update(UpdateSurveyRequest $request, Survey $survey): SurveyResource
    {
        $survey = UpdateSurvey::run($survey, $request->validated());

        return SurveyResource::make($survey);
    }

    public function destroy(Survey $survey)
    {
        $this->authorize('delete', $survey);

        DeleteSurvey::run($survey);

        return response()->json(['message' => 'Survey deleted successfully']);
    }

    public function duplicate(Request $request, Survey $survey): SurveyResource
    {
        $this->authorize('create', Survey::class);

        $newSurvey = DuplicateSurvey::run($survey, $request->user());

        return SurveyResource::make($newSurvey);
    }
}
