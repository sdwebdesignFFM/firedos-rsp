<?php

namespace App\Actions\Survey;

use App\Models\Survey;
use Lorisleiva\Actions\Concerns\AsAction;

class DeleteSurvey
{
    use AsAction;

    public function handle(Survey $survey): bool
    {
        return $survey->delete();
    }
}
