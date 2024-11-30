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
            'id' => $this->DOCCON,
            'document_number' => $this->DOCNUM,
            'document_type' => $this->DOCTYPE,
            'item_number' => $this->ITEMNUM,
            'item_type' => $this->ITEMTYPE,
            'material_code' => $this->MATERIAL,
            'material_description' => $this->MTEXT,
            'quantity' => $this->QUANTITY,
            'open_quantity' => $this->AVAILQTY,
            'quantity_unit' => $this->QUNIT,
            'gross_amount' => Number::currency($this->GROSS, 'EUR'),
            'desired_delivery_date' => $this->DESDLVDATE->format('Y-m-d'),
        ];
    }
}
