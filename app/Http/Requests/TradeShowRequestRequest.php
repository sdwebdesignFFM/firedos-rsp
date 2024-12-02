<?php

namespace App\Http\Requests;

use App\Models\Enums\ShippingMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class TradeShowRequestRequest extends FormRequest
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
            // Show Information
            'trade_show_name' => 'required|string',
            'location' => 'required|string',
            'starts_at' => 'required|date|before:ends_at|after:today',
            'ends_at' => 'required|date|after:starts_at|after:today',
            'exhibits' => ['required', 'array', 'min:1'],
            'exhibits.*' => 'required|exists:trade_show_request_materials,id',
            'tools' => 'nullable|array',
            'tools.*' => 'required|string',
            'shipping_method' => ['required', new Enum(ShippingMethod::class)],

            // Marketing Materials
            'banners' => 'nullable|array',
            'banners.*.id' => 'required|exists:trade_show_request_materials,id',
            'banners.*.quantity' => 'required|integer|min:1',
            'rollups' => 'nullable|array',
            'rollups.*.id' => 'required|exists:trade_show_request_materials,id',
            'rollups.*.quantity' => 'required|integer|min:1',
            'brochures' => 'nullable|array',
            'brochures.*.id' => 'required|exists:trade_show_request_materials,id',
            'brochures.*.quantity' => 'required|integer|min:1',
            'flyers' => 'nullable|array',
            'flyers.*.id' => 'required|exists:trade_show_request_materials,id',
            'flyers.*.quantity' => 'required|integer|min:1',
            'giveaways' => 'nullable|array',
            'giveaways.*.id' => 'required|exists:trade_show_request_materials,id',
            'giveaways.*.quantity' => 'required|integer|min:1',
            'data_sheet_stands_quantity' => 'nullable|integer',
            'brochure_stand_needed' => 'nullable|boolean',
            'additional_equipment' => 'nullable|string',
            'exhibitor_pass_names' => 'nullable|array',
            'exhibitor_pass_names.*.name' => 'required|string',
            'exhibitor_pass_names.*.email' => 'nullable|email',
            'parking_tickets_quantity' => 'nullable|integer',

            // Contact Information
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|email',
        ];
    }
}
