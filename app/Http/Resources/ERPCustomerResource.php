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
            'id' => $this->id,
            'customer_id' => $this->customer_id,
            'organization' => $this->whenLoaded('organization', fn () => $this->organization),
            'name' => $this->name,
            'additional_info' => $this->additional_info,
            'zip_code' => $this->zip_code,
            'city' => $this->city,
            'street' => $this->street,
            'phone' => $this->phone,
            'email' => $this->email,
            'price_list_type' => $this->price_list_type,
            'sales_department' => $this->sales_department,
        ];
    }
}
