<?php

namespace App\Actions\Survey;

use App\Models\Enums\SurveyResponseStatus;
use App\Models\Survey;
use App\Models\SurveyUserResponse;
use App\Models\User;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Lorisleiva\Actions\Concerns\AsAction;

class RecordSurveyResponse
{
    use AsAction;

    public function handle(Survey $survey, User $user, string $action): SurveyUserResponse
    {
        $response = SurveyUserResponse::firstOrCreate(
            ['survey_id' => $survey->id, 'user_id' => $user->id],
            ['status' => SurveyResponseStatus::Pending, 'display_count' => 0]
        );

        return match ($action) {
            'participate' => $this->markAsParticipating($response),
            'participated' => $this->markAsParticipated($response),
            'decline', 'declined' => $this->markAsDeclined($response),
            'remind_later' => $this->markAsRemindLater($response),
            default => throw new InvalidArgumentException("Invalid action: {$action}"),
        };
    }

    private function markAsParticipating(SurveyUserResponse $response): SurveyUserResponse
    {
        $token = strtoupper(Str::random(8));

        $response->update([
            'completion_token' => $token,
            'display_count' => $response->display_count + 1,
        ]);

        return $response->fresh();
    }

    private function markAsParticipated(SurveyUserResponse $response): SurveyUserResponse
    {
        $response->markAsParticipated();

        return $response->fresh();
    }

    private function markAsDeclined(SurveyUserResponse $response): SurveyUserResponse
    {
        $response->markAsDeclined();

        return $response->fresh();
    }

    private function markAsRemindLater(SurveyUserResponse $response): SurveyUserResponse
    {
        $response->markAsRemindLater();

        return $response->fresh();
    }
}
