<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SurveyPopupResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $request->user();
        $response = $this->whenLoaded('userResponses', function () use ($user) {
            return $this->userResponses->where('user_id', $user?->id)->first();
        });

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'forms_url' => $this->forms_url,
            'token_question_id' => $this->token_question_id,
            'user_greeting' => $user ? $this->getUserGreeting($user) : 'Hello,',
            'display_count' => $response?->display_count ?? 0,
            'max_displays' => $this->max_displays,
        ];
    }

    private function getUserGreeting($user): string
    {
        $name = trim($user->name);

        if (empty($name)) {
            return 'Hello,';
        }

        return "Hello {$name},";
    }
}
