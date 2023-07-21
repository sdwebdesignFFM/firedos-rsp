<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShareResource extends JsonResource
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
            'file_id' => $this->file_id,
            'folder_id' => $this->folder_id,
            'owner_id' => $this->owner_id,
            'group_id' => $this->group_id,
            'shared_with_id' => $this->shared_with_id,
            'external_user_id' => $this->external_user_id,
            'permission' => $this->permission,
            'expires_at' => $this->expires_at,
        ];
    }
}
