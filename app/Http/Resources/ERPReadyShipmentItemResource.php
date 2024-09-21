<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ERPReadyShipmentItemResource extends JsonResource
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
            'erpCustomer' => $this->whenLoaded('erpCustomer'),
            'document_number' => $this->document_number,
            'document_type' => $this->document_type,
            'item_number' => $this->item_number,
            'item_type' => $this->item_type,
            'material_code' => $this->material_code,
            'material_description' => $this->material_description,
            'quantity' => $this->quantity,
            'open_quantity' => $this->open_quantity,
            'quantity_unit' => $this->quantity_unit,
            'desired_delivery_date' => $this->desired_delivery_date->format('Y-m-d'),
        ];
    }
}
