<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Number;

class ERPOpenQuotationItemResource extends JsonResource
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
            'erp_open_quotation_id' => $this->DOCNUM,
            'item_number' => $this->ITEMNUM,
            'item_type' => $this->ITEMTYPE,
            'material_code' => $this->MATERIAL,
            'material_description' => $this->MTEXT,
            'quantity' => $this->QUANTITY,
            'quantity_unit' => $this->QUNIT,
            'gross_amount' => Number::currency($this->GROSS, 'EUR'),
            'desired_delivery_date' => $this->DESDLVDATE->format('Y-m-d'),
        ];
    }
}
