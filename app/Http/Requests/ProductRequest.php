<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
            'featured_image' => ['nullable', 'image'],
            'gallery_images' => ['nullable', 'array'],
            'gallery_images.*' => ['image'],
        ];
    }
}
