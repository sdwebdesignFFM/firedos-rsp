<?php

namespace App\Http\Requests;

use App\Models\Enums\SharePermissionType;
use App\Rules\UniqueFolderOnSameLevelRule;
use App\Rules\WritableParentFolderRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class FolderRequest extends FormRequest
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
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9_\- ]+$/',
                new UniqueFolderOnSameLevelRule($this->parentId ?? null)
            ],

            'parentId' => [
                'nullable',
                'exists:folders,id',
                new WritableParentFolderRule()
            ],

            'shareWithUsers' => 'nullable|array',
            'shareWithUsers.*.id' => 'exists:users,id',
            'shareWithUsers.*.permission' => ['required', new Enum(SharePermissionType::class)],

            'shareWithGroups' => 'nullable|array',
            'shareWithGroups.*.id' => 'exists:groups,id',
            'shareWithGroups.*.permission' => ['required', new Enum(SharePermissionType::class)],
        ];
    }
}
