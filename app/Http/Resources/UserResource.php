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
            'organization' => OrganizationResource::make($this->whenLoaded('organization')),
            'groups' => GroupResource::collection($this->whenLoaded('groups')),
            'name' => $this->name,
            'email' => $this->email,
            'locale' => $this->locale,
            'timezone' => $this->timezone,
            'avatar' => $this->avatar,
            'role' => $this->roles->first()?->name,
            'email_verified_at' => $this->email_verified_at,
            'created_at' => $this->created_at,
            'last_login_at' => $this->last_login_at,
            'last_activity_at' => $this->last_activity_at,
            'last_login_at_diff' => $this->last_login_at?->diffForHumans(),
            'last_activity_at_diff' => $this->last_activity_at?->diffForHumans(),
            'settings' => $this->whenLoaded('userSettings'),
            'used_storage_volume' => (int) $this->used_storage_volume,
            'has_pending_invitation' => $this->hasPendingInvitation(),
            'gdpr_accepted_at' => $this->gdpr_accepted_at?->format('Y-m-d'),
        ];
    }
}
