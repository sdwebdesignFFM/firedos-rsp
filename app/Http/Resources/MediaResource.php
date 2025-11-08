<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MediaResource extends JsonResource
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
            'name' => $this->name,
            'original_url' => $this->getMediaUrl(),
        ];
    }

    /**
     * Get the appropriate URL for the media file.
     * Returns temporary signed URL for order documents, direct URL otherwise.
     */
    protected function getMediaUrl(): string
    {
        // Check if this is an order document
        if (in_array($this->collection_name, [
            'offerFiles',
            'orderConfirmationFiles',
            'invoices',
            'shippingDocuments'
        ])) {
            return Storage::disk($this->disk)->temporaryUrl(
                $this->getPathRelativeToRoot(),
                now()->addHour()
            );
        }

        // For all other media, use direct URL
        return $this->original_url;
    }
}
