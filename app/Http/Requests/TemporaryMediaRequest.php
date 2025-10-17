<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TemporaryMediaRequest extends FormRequest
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
            'image' => ['image', 'max:10240', 'mimes:jpg,jpeg,png,svg', 'required_without:other_file'],
            'other_file' => ['file', 'max:1024', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx', 'required_without:image'],
            'draftId' => 'nullable|uuid',
        ];
    }
}
