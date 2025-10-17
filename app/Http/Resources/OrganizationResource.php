<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrganizationResource extends JsonResource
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
            'erp_id' => $this->erp_id,
            'customer' => $this->whenLoaded('erpCustomer', fn () => ERPCustomerResource::make($this->erpCustomer)),
            'name' => $this->name,
            'additional_information' => $this->additional_information,
            'logo' => $this->logo,
            'billingAddress' => $this->whenLoaded('billingAddress'),
            'shippingAddress' => $this->whenLoaded('shippingAddress'),
            'users' => $this->whenLoaded('users'),
            'organizationBudgetForCurrentYear' => $this->whenLoaded('organizationBudgetForCurrentYear', fn () => OrganizationBudgetResource::make($this->organizationBudgetForCurrentYear)),
            'organizationBudgets' => $this->whenLoaded('organizationBudgets', fn () => OrganizationBudgetResource::collection($this->organizationBudgets)),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
