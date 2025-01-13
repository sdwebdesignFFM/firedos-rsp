<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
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
        $creditBalance = $this->user()->creditBalance;

        return [
            'requestedCreditAmount' => 'required|numeric|min:0|max:' . $creditBalance,
            'hasDifferentShippingAddress' => 'required|boolean',
            'email' => 'nullable|required_if:hasDifferentShippingAddress,true|email',
            'name' => 'nullable|required_if:hasDifferentShippingAddress,true|string',
            'street' => 'nullable|required_if:hasDifferentShippingAddress,true|string',
            'city' => 'nullable|required_if:hasDifferentShippingAddress,true|string',
            'zipCode' => 'nullable|required_if:hasDifferentShippingAddress,true|string',
            'state' => 'nullable|required_if:hasDifferentShippingAddress,true|string',
            'country' => 'nullable|required_if:hasDifferentShippingAddress,true|string',
            'phone' => 'nullable|required_if:hasDifferentShippingAddress,true|string',
        ];
    }
}
