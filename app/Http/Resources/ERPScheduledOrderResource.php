<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Number;

class ERPScheduledOrderResource extends JsonResource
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
            'document_type' => $this->document_type,
            'valid_from' => $this->valid_from->format('Y-m-d'),
            'customer_id' => $this->customer_id,
            'customer' => $this->whenLoaded('erpCustomer', fn() => new ERPCustomerResource($this->erpCustomer)),
            'items' => $this->whenLoaded('items', fn() => ERPScheduledOrderItemResource::collection($this->items), []),
            'total_amount' => Number::currency($this->total_amount, 'EUR'),
            'country' => $this->country,
            'sales_department' => $this->sales_department,
            'department_name' => $this->department_name,
            'contact_number' => $this->contact_number,
            'email' => $this->email,
        ];
    }
}
