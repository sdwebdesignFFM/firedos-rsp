<?php

namespace App\Http\Requests;

use App\Models\Enums\SharePermissionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ShareRequest extends FormRequest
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
            'shareWithUsers' => 'nullable|array',
            'shareWithUsers.*.internal_user_id' => [
                'nullable', 'exists:users,id', 'required_without:shareWithUsers.*.external_email'
            ],
            'shareWithUsers.*.external_email' => [
                'nullable', 'email', 'required_without:shareWithUsers.*.internal_user_id'
            ],
            'shareWithUsers.*.permission' => ['required', new Enum(SharePermissionType::class)],

            'shareWithGroups' => 'nullable|array',
            'shareWithGroups.*.group_id' => ['exists:groups,id', 'required'],
            'shareWithGroups.*.permission' => ['required', new Enum(SharePermissionType::class)],

            'message' => 'nullable|string',
        ];
    }
}
