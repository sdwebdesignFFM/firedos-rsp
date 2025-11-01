<?php

namespace App\Http\Requests;

use App\Models\Enums\SharePermissionType;
use App\Rules\PreventCircularFolderReferenceRule;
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
                new UniqueFolderOnSameLevelRule($this->parentId ?? null, $this->route('folder')),
            ],

            'parentId' => [
                'nullable',
                'exists:folders,id',
                new WritableParentFolderRule,
                new PreventCircularFolderReferenceRule($this->route('folder')),
            ],

            'userShares' => 'nullable|array',
            'userShares.*.internal_user_id' => [
                'nullable',
                'exists:users,id',
                'required_without:userShares.*.external_email',
            ],
            'userShares.*.external_email' => [
                'nullable',
                'email',
                'required_without:userShares.*.internal_user_id',
            ],
            'userShares.*.permission' => ['required', new Enum(SharePermissionType::class)],

            'groupShares' => 'nullable|array',
            'groupShares.*.group_id' => ['exists:groups,id', 'required'],
            'groupShares.*.permission' => ['required', new Enum(SharePermissionType::class)],

            'message' => 'nullable|string',
        ];
    }
}
