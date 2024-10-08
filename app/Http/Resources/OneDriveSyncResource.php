<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OneDriveSyncResource extends JsonResource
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
            'folderName' => $this->folder_name,
            'path' => urldecode($this->path),
            'syncStatus' => $this->sync_status,
            'lastSyncedAt' => $this->last_synced_at->format('F j, Y H:i'),
        ];
    }
}
