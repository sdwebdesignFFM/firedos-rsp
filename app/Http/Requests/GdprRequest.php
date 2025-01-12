<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GdprRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'gdpr_accepted_at' => ['required', 'boolean', 'accepted'],
            'gdpr_visible_to_other_users' => ['required', 'boolean', 'accepted'],
            'gdpr_chats_and_messages' => ['required', 'boolean', 'accepted'],
        ];
    }
}
