<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ERPCustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->CUSTOMER,
            'company_name' => $this->NAME1,
            'additional_information' => $this->NAME2,
            'zip_code' => $this->ZIPTSTREET,
            'city' => $this->CITY,
            'country' => $this->COUNTRY,
            'currency' => $this->CURRENCY,
            'is_active' => $this->is_active,
        ];
    }
}
