<?php

namespace App\Http\Requests;

use App\Models\Enums\UserSettingType;
use App\Rules\UserSettingValueByType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UserSettingRequest extends FormRequest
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
            'settings' => ['required', 'array'],
            'settings.*.key' => ['required', 'string', new Enum(UserSettingType::class)],
            'settings.*.value' => [
                'required',
                new UserSettingValueByType(),
            ],
        ];
    }
}
