<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Number;

class ERPOpenQuotationResource extends JsonResource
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
            'customer_id' => $this->customer,
            'customer_name' => $this->name1,
            'gross_amount' => Number::currency($this->gross, 'EUR'),
            'total_discount_amount' => Number::currency($this->totdiscamnt, 'EUR'),
            'grand_total' => Number::currency($this->grandtotal, 'EUR'),
            'sales_department' => $this->salesdept,
            'currency' => $this->currency,
            'valid_from' => $this->validfrom->format('Y-m-d'),
            'valid_until' => $this->validuntil->format('Y-m-d'),
            'valid_until_for_humans' => $this->validuntil->diffForHumans(),
            'items' => ERPOpenQuotationItemResource::collection($this->items),
        ];
    }
}
