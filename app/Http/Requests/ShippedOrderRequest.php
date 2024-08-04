<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShippedOrderRequest extends FormRequest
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
            'invoice' => ['required', 'file', 'mimes:pdf'],
            'shippingDocuments' => ['required', 'array'],
            'shippingDocuments.*' => ['file', 'mimes:pdf'],
            'shippingDate' => ['required', 'date'],
        ];
    }
}
