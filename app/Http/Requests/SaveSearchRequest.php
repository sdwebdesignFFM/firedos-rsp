<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveSearchRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:100'],
            'query' => ['required', 'string', 'min:2', 'max:255'],
            'filters' => ['nullable', 'array'],
            'filters.date_from' => ['nullable', 'date'],
            'filters.date_to' => ['nullable', 'date', 'after_or_equal:filters.date_from'],
            'filters.file_types' => ['nullable', 'array'],
            'filters.file_types.*' => ['string', 'max:20'],
            'filters.min_size' => ['nullable', 'integer', 'min:0'],
            'filters.max_size' => ['nullable', 'integer', 'min:0', 'gt:filters.min_size'],
            'filters.owner_id' => ['nullable', 'exists:users,id'],
            'filters.folder_id' => ['nullable', 'string', 'exists:folders,id'],
            'filters.tags' => ['nullable', 'array'],
            'filters.tags.*' => ['string', 'max:50'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'A name for the saved search is required.',
            'name.max' => 'Saved search name cannot exceed 100 characters.',
            'query.required' => 'A search query is required.',
            'query.min' => 'Search query must be at least 2 characters.',
            'filters.date_to.after_or_equal' => 'End date must be after or equal to start date.',
            'filters.max_size.gt' => 'Maximum size must be greater than minimum size.',
        ];
    }
}
