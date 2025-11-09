<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StickyNoteResource extends JsonResource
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
            'board_id' => $this->board_id,
            'user' => $this->whenLoaded('user'),
            'type' => $this->type,
            'title' => $this->title,
            'body' => $this->body,
            'image_url' => $this->media->first()?->getUrl(),
            'is_pinned' => $this->is_pinned,
            'is_public' => $this->is_public,
            'color' => $this->color,
            'locale' => $this->locale,
            'likes' => $this->whenLoaded('likes'),
            'comments' => $this->whenLoaded('comments'),
            'comments_count' => $this->whenCounted('comments_count'),
            'translations' => $this->whenLoaded('translations'),
            'created_at' => $this->created_at,
            'created_at_for_humans' => $this->created_at->diffForHumans(),
            'updated_at' => $this->updated_at,
        ];
    }
}
