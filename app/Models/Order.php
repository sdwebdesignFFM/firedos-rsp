<?php

namespace App\Models;

use App\Models\Enums\OrderStatus;
use App\Models\StateMachines\Order\{
    CancelledOrderState,
    ConfirmedOrderState,
    DeliveredOrderState,
    DiscardedOrderState,
    DraftOrderState,
    OrderStateContract,
    PendingOrderState,
    ProcessedOrderState,
    RefundedOrderState,
    ShippedOrderState,
    ReturnedOrderState,
};
use App\Models\Traits\Addressable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;
    use Addressable;

    protected $fillable = [
        'user_id',
        'total_price',
        'status',
        'ordered_at',
        'sent_to_erp_at',
    ];

    protected $casts = [
        'status' => OrderStatus::class,
        'ordered_at' => 'datetime',
        'sent_to_erp_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => OrderStatus::DRAFT->value,
    ];

    protected $with = [
        'orderItems',
    ];

    public function totalPrice(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value / 100,
            set: fn ($value) => $value * 100,
        );
    }

    public function state(): OrderStateContract
    {
        return match ($this->status) {
            OrderStatus::DRAFT => new DraftOrderState($this),
            OrderStatus::PENDING => new PendingOrderState($this),
            OrderStatus::CONFIRMED => new ConfirmedOrderState($this),
            OrderStatus::PROCESSING => new ProcessedOrderState($this),
            OrderStatus::SHIPPED => new ShippedOrderState($this),
            OrderStatus::DELIVERED => new DeliveredOrderState($this),
            OrderStatus::CANCELLED => new CancelledOrderState($this),
            OrderStatus::RETURNED => new ReturnedOrderState($this),
            OrderStatus::REFUNDED => new RefundedOrderState($this),
            OrderStatus::DISCARDED => new DiscardedOrderState($this),
            default => throw new \Exception('Invalid order status'),
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isSentToERP()
    {
        return !is_null($this->sent_to_erp_at);
    }

    public function markAsSentToERP()
    {
        $this->update([
            'sent_to_erp_at' => now(),
        ]);
    }

    public function updateTotalPrice()
    {
        $this->update([
            'total_price' => $this->orderItems->sum(
                fn (OrderItem $orderItem) => $orderItem->price_at_time_of_purchase * $orderItem->quantity
            ),
        ]);
    }

    public function scopeWithoutDrafts(Builder $query)
    {
        $query->where('status', '!=', OrderStatus::DRAFT);
    }
}
