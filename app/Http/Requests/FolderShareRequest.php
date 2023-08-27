<?php

namespace App\Http\Requests;

use App\Models\Enums\SharePermissionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class FolderShareRequest extends FormRequest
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
            'shareWithUsers.*.id' => ['exists:users,id', 'required'],
            'shareWithUsers.*.permission' => ['required', new Enum(SharePermissionType::class)],

            'shareWithGroups' => 'nullable|array',
            'shareWithGroups.*.id' => ['exists:groups,id', 'required'],
            'shareWithGroups.*.permission' => ['required', new Enum(SharePermissionType::class)],
        ];
    }
}
