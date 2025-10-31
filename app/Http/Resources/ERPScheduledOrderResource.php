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
            'id' => $this->DOCCON,
            'document_number' => $this->DOCNUM,
            'document_type' => $this->DOCTYPE,
            'valid_from' => $this->VALIDFROM->format('Y-m-d'),
            'customer_id' => $this->CUSTOMER,
            'customer' => $this->whenLoaded('erpCustomer', fn () => new ERPCustomerResource($this->erpCustomer)),
            'items' => $this->whenLoaded('items', fn () => ERPScheduledOrderItemResource::collection($this->items), []),
            'total_amount' => Number::currency($this->GRANDTOTAL, 'EUR'),
            'country' => $this->COUNTRY,
            'sales_department' => $this->SALDEPT,
            'department_name' => $this->DEPTNAME,
            'contact_number' => $this->CONTACTNUM,
            'email' => $this->EMAIL,
        ];
    }
}
