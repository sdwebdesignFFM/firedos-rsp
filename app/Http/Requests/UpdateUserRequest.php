<?php

namespace App\Http\Requests;

use App\Models\Enums\RoleType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateUserRequest extends FormRequest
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
            'name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:users,email,' . $this->user->id],
            'role' => ['required', new Enum(RoleType::class)],
            'groupIds' => 'array|nullable',
            'groupIds.*' => 'exists:groups,id',
            'organization_id' => 'nullable|required_if:role,partner|exists:organizations,id|prohibited_if:role,admin,staff',
        ];
    }
}
