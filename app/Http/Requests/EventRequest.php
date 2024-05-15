<?php

namespace App\Http\Requests;

use App\Models\Enums\CalendarEventType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class EventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'string', new Enum(CalendarEventType::class)],
            'is_full_day' => ['required', 'boolean'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required_unless:is_full_day,true', 'date', 'after_or_equal:starts_at'],
            'location' => ['nullable', 'string', 'max:255'],
            'link' => ['nullable', 'string', 'max:255', 'url'],
            'reminder_time_in_minutes' => ['nullable', 'integer'],

            'selectedParticipants' => ['nullable', 'array'],
            'selectedParticipants.*' => ['required', 'string', 'email'],
            'selectedGroups' => ['nullable', 'array'],
            'selectedGroups.*' => ['required', 'integer', 'exists:groups,id'],
        ];
    }
}
