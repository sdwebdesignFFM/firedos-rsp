<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ForumThreadResource extends JsonResource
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
            'forum_category_id' => $this->forum_category_id,
            'category' => $this->whenLoaded('category'),
            'user_id' => $this->user_id,
            'user' => UserResource::make($this->whenLoaded('user')),
            'title' => $this->title,
            'body' => $this->body,
            'strippedBody' => $this->strippedBody,
            'posts' => $this->whenLoaded('posts'),
            'latest_post' => $this->whenLoaded('latestPost'),
            'posts_count' => $this->posts_count,
            'view_count' => $this->view_count,
            'likes_count' => $this->likes_count,
            'isFollowing' => $this->whenLoaded('followers', function () {
                return $this->followers->contains(auth()->id());
            }) ?? false,
            'is_solved_at' => $this->is_solved_at,
            'solution_id' => $this->solution_id,
            'pinned_at' => $this->pinned_at,
            'published_at' => $this->published_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
