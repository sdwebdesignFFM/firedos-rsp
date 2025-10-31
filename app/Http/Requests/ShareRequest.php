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
            'userShares' => 'nullable|array',
            'userShares.*.internal_user_id' => [
                'nullable', 'exists:users,id', 'required_without:userShares.*.external_email',
            ],
            'userShares.*.external_email' => [
                'nullable', 'email', 'required_without:userShares.*.internal_user_id',
            ],
            'userShares.*.permission' => ['required', new Enum(SharePermissionType::class)],

            'groupShares' => 'nullable|array',
            'groupShares.*.group_id' => ['exists:groups,id', 'required'],
            'groupShares.*.permission' => ['required', new Enum(SharePermissionType::class)],

            'message' => 'nullable|string',
        ];
    }
}
