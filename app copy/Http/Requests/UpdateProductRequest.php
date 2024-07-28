<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
            'categoryIds' => ['required', 'array'],
            'categoryIds.*' => ['exists:product_categories,id'],
            'description' => ['nullable', 'string'],
            // TODO: should be 0 if is_internal or is_digital is true
            'price' => ['required', 'numeric', 'min:0'],
            // TODO: should be 0 if is_digital is true
            'quantity' => ['required', 'integer', 'min:0'],
            'is_internal' => ['required', 'boolean'],
            'is_digital' => ['required', 'boolean'],
            'file_id' => ['nullable', 'exists:files,id', 'required_if:is_digital,true'],
            'removed_image_ids' => ['nullable', 'array'],
            'removed_image_ids.*' => ['nullable', 'exists:media,id'],
            'temporary_featured_image' => ['nullable', 'array'],
            'temporary_featured_image.id' => ['nullable', 'exists:media,id'],
            'temporary_gallery_images' => ['nullable', 'array'],
            'temporary_gallery_images.*id' => ['required', 'exists:media,id'],
        ];
    }
}
