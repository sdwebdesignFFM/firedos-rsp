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
            'id' => $this->id,
            'document_number' => $this->document_number,
            'customer_id' => $this->customer_id,
            'customer_name' => $this->customer_name,
            'gross_amount' => Number::currency($this->gross_amount, 'EUR'),
            'total_discount_amount' => Number::currency($this->total_discount_amount, 'EUR'),
            'grand_total' => Number::currency($this->grand_total, 'EUR'),
            'sales_department' => $this->sales_department,
            'currency' => $this->currency,
            'valid_from' => $this->valid_from->format('Y-m-d'),
            'valid_until' => $this->valid_until->format('Y-m-d'),
            'valid_until_for_humans' => $this->valid_until->diffForHumans(),
            'items' => ERPOpenQuotationItemResource::collection($this->items),
        ];
    }
}
