<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ERPProjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'pronum' => $this->PRONUM,
            'client' => $this->CLIENT,
            'client_name' => $this->whenLoaded('erpCustomer', fn () => $this->erpCustomer?->name),
            'title' => $this->TITEL,
            'contact_number' => $this->CONTACTNUM,
            'status' => $this->STATUS,
            'phase' => $this->PHASE,
            'project_start' => $this->PROSTART?->format('Y-m-d'),
            'probability' => $this->PROBABILITY,
            'client_country' => $this->CCOUNTRY,
            'country' => $this->COUNTRY,
            'information' => $this->INFORMATION,
            'volume' => $this->VOLUME,
            'created_by' => $this->CREATEDBY,
            'created_at' => $this->CREATEDAT?->format('Y-m-d H:i:s'),
            'changed_by' => $this->CHANGEDBY,
            'changed_at' => $this->CHANGEDAT?->format('Y-m-d H:i:s'),
            'project_number' => $this->PROJECTNUMBER,
            'relation_id' => $this->RELATION_ID,
            'won_lost' => $this->WONLOST,
            'additional_info' => $this->INFO2,
            'sp_protect' => $this->SPPROTECT,
            'is_sp_protect' => (bool) $this->ISSPPROTECT,
            'company' => $this->COMPANY,
            'is_deleted' => (bool) $this->ISDELETE,
        ];
    }
}
