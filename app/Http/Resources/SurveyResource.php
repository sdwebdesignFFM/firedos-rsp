<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SurveyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'forms_url' => $this->forms_url,
            'token_question_id' => $this->token_question_id,
            'starts_at' => $this->starts_at?->toISOString(),
            'ends_at' => $this->ends_at?->toISOString(),
            'max_displays' => $this->max_displays,
            'is_active' => $this->is_active,
            'is_currently_active' => $this->isActive(),
            'created_by' => $this->created_by,
            'creator' => UserResource::make($this->whenLoaded('creator')),
            'target_users' => UserResource::collection($this->whenLoaded('targetUsers')),
            'target_groups' => GroupResource::collection($this->whenLoaded('targetGroups')),
            'target_organizations' => OrganizationResource::collection($this->whenLoaded('targetOrganizations')),
            'targets' => $this->when(
                $this->relationLoaded('targets'),
                fn () => $this->targets->map(fn ($target) => [
                    'id' => $target->id,
                    'survey_id' => $target->survey_id,
                    'targetable_type' => ucfirst(class_basename($target->targetable_type)),
                    'targetable_id' => $target->targetable_id,
                ])
            ),
            'user_responses_count' => $this->whenCounted('userResponses'),
            'targeted_users_count' => $this->when(
                isset($this->targeted_users_count),
                fn () => $this->targeted_users_count
            ),
            'participated_count' => $this->when(
                isset($this->participated_count),
                fn () => $this->participated_count
            ),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
