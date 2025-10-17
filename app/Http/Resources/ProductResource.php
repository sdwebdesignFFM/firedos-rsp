<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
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
            'name' => $this->name,
            'productCategories' => ProductCategoryResource::collection($this->whenLoaded('productCategories')),
            'description' => $this->description,
            'price' => $this->price,
            'quantity' => $this->quantity,
            'is_internal' => $this->is_internal,
            'is_digital' => (bool) $this->file_id,
            'featured_image' => MediaResource::make($this->featuredImage),
            'gallery_images' => MediaResource::collection($this->gallery),
            'file_id' => $this->file_id,
            'file' => ProductFileResource::make($this->whenLoaded('file')),
            'published_at' => $this->published_at,
            'digitalProductDownloadLink' => $this->digitalProductDownloadLink,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
