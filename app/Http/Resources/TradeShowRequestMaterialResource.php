<?php

namespace App\Http\Resources;

use App\Models\Enums\TradeShowRequestMaterialType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TradeShowRequestMaterialResource extends JsonResource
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
            'type' => $this->type,
            'type_label' => TradeShowRequestMaterialType::getLabel($this->type),
            'name' => $this->name,
            'material_number' => $this->material_number,
            'image' => MediaResource::make($this->getFirstMedia('image')),
        ];
    }
}
