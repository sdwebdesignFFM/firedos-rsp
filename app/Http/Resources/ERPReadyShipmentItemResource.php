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
            'CUSTOMER' => $this->CUSTOMER,
            'DOCTYPE' => $this->DOCTYPE,
            'DOCNUM' => $this->DOCNUM,
            'ITEMNUM' => $this->ITEMNUM,
            'ITEMTYPE' => $this->ITEMTYPE,
            'MATERIAL' => $this->MATERIAL,
            'MTEXT' => $this->MTEXT,
            'QUANTITY' => $this->QUANTITY,
            'OPENQUANTITY' => $this->OPENQUANTITY,
            'QUNIT' => $this->QUNIT,
            'DESDLVDATE' => $this->DESDLVDATE->format('Y-m-d'),
        ];
    }
}
