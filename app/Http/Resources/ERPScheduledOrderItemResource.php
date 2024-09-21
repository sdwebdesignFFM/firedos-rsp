<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Number;

class ERPScheduledOrderItemResource extends JsonResource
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
            'document_type' => $this->document_type,
            'item_number' => $this->item_number,
            'item_type' => $this->item_type,
            'material_code' => $this->material_code,
            'material_description' => $this->material_description,
            'quantity' => $this->quantity,
            'quantity_unit' => $this->quantity_unit,
            'gross_amount' => Number::currency($this->gross_amount, 'EUR'),
            'desired_delivery_date' => $this->desired_delivery_date,
        ];
    }
}
