<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GlossaryRequest extends FormRequest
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
            'name' => 'required|string',
            'source_lang' => [
                'required',
                'string',
                Rule::unique('glossaries')
                    ->ignore($this->route('glossary')?->id)
                    ->where(function ($query) {
                        return $query->where('target_lang', $this->input('target_lang'));
                    }),
            ],
            'entries' => 'required|array',
            'entries.*.source' => 'required|string',
            'entries.*.target' => 'required|string',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'source_lang.unique' => 'The combination of source and target language already exists.',
        ];
    }
}
