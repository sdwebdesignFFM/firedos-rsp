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
            'DOCNUM' => $this->DOCNUM,
            'DOCTYPE' => $this->DOCTYPE,
            'VALIDFROM' => $this->VALIDFROM->format('Y-m-d'),
            'CUSTOMER' => $this->CUSTOMER,
            'GRANDTOTAL' => Number::currency($this->GRANDTOTAL, 'EUR'),
        ];
    }
}
