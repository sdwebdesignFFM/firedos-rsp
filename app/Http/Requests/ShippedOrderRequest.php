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
            'invoices' => ['required', 'array'],
            'invoices.*' => ['file', 'mimes:pdf,jpg,jpeg,png'],
            'shippingDocuments' => ['required', 'array'],
            'shippingDocuments.*' => ['file', 'mimes:pdf,jpg,jpeg,png'],
            'shippingDate' => ['required', 'date'],
        ];
    }
}
