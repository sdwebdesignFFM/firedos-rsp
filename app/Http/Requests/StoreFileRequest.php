<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFileRequest extends FormRequest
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
            'files' => 'required|array',
            'files.*' => 'required|file|max:120000|mimes:pdf,docx,doc,xlsx,xls,pptx,ppt,txt,zip,jpg,jpeg,png,gif,json,tiff,tif,eps,mp4,mov,webm,avi,mkv,m4v',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:255',
        ];
    }
}
