<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            'userId' => $this->user_id,
            'user' => UserResource::make($this->whenLoaded('user')),
            'totalPrice' => $this->total_price,
            'discount' => $this->discount,
            'shippingCost' => $this->shipping_cost,
            'orderItems' => OrderItemResource::collection($this->whenLoaded('orderItems')),
            'addresses' => $this->whenLoaded('addresses'),
            'billingAddress' => $this->whenLoaded('billingAddress'),
            'shippingAddress' => $this->whenLoaded('shippingAddress'),
            'offerFiles' => MediaResource::collection($this->getMedia('offerFiles')),
            'orderConfirmationFiles' => MediaResource::collection($this->getMedia('orderConfirmationFiles')),
            'declineReason' => $this->decline_reason,
            'status' => $this->status,
            'orderedAt' => $this->ordered_at?->format('Y-m-d'),
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,
        ];
    }
}
