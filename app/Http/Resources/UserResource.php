<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'organization_id' => $this->organization_id,
            'organization' => $this->whenLoaded('organization'),
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->roles->first()?->name,
            'created_at' => $this->created_at,
            'settings' => $this->whenLoaded('userSettings'),
            'used_storage_volume' => (int)$this->used_storage_volume,
        ];
    }
}
