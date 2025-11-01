<?php

namespace App\Http\Resources;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FileFeedItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Append thumbnail_url accessor explicitly since it's no longer auto-appended
        $this->resource->append('thumbnail_url');

        // Start with File model's basic attributes
        $fileData = $this->only([
            'id',
            'name',
            'extension',
            'mime_type',
            'size',
            'thumbnail_url',
        ]);

        // Determine the actor based on activity type
        $actor = null;
        if ($this->activity_type === 'share' && $this->shared_by_id) {
            $sharedBy = User::find($this->shared_by_id);
            if ($sharedBy) {
                $actor = UserResource::make($sharedBy)->only(['id', 'name', 'avatar']);
                $actor['role'] = 'sharer';
            }
        } else {
            $owner = $this->owner ?? User::find($this->owner_id);
            if ($owner) {
                $actor = UserResource::make($owner)->only(['id', 'name', 'avatar']);
                $actor['role'] = 'uploader';
            }
        }

        // Add feed-specific attributes
        return array_merge($fileData, [
            'activity_type' => $this->activity_type,
            'activity_date' => $this->activity_date,
            'activity_date_formatted' => $this->activity_date ? Carbon::parse($this->activity_date)->diffForHumans() : null,
            'actor' => $actor,
            'folder' => $this->folder ? [
                'id' => $this->folder->id,
                'name' => $this->folder->name,
                'path' => $this->folder->path ?? '/',
            ] : null,
            'permissions' => [
                'can_download' => $request->user()?->can('download', $this->resource) ?? false,
                'can_share' => $request->user()?->can('share', $this->resource) ?? false,
                'can_delete' => $request->user()?->can('delete', $this->resource) ?? false,
                'can_update' => $request->user()?->can('update', $this->resource) ?? false,
            ],
            'download_url' => route('files.download', $this->id),
        ]);
    }
}
