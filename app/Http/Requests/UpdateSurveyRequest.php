<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSurveyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('survey'));
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'forms_url' => 'sometimes|required|url|max:2048',
            'token_question_id' => 'nullable|string|max:255',
            'starts_at' => 'sometimes|required|date',
            'ends_at' => 'sometimes|required|date|after:starts_at',
            'max_displays' => 'nullable|integer|min:1|max:100',
            'is_active' => 'nullable|boolean',
            // Support both naming conventions
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'exists:users,id',
            'group_ids' => 'nullable|array',
            'group_ids.*' => 'exists:groups,id',
            'organization_ids' => 'nullable|array',
            'organization_ids.*' => 'exists:organizations,id',
            'target_users' => 'nullable|array',
            'target_users.*' => 'exists:users,id',
            'target_groups' => 'nullable|array',
            'target_groups.*' => 'exists:groups,id',
            'target_organizations' => 'nullable|array',
            'target_organizations.*' => 'exists:organizations,id',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'A survey title is required.',
            'forms_url.required' => 'A Microsoft Forms URL is required.',
            'forms_url.url' => 'Please enter a valid URL.',
            'starts_at.required' => 'A start date is required.',
            'ends_at.required' => 'An end date is required.',
            'ends_at.after' => 'The end date must be after the start date.',
        ];
    }
}
