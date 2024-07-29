<?php

namespace App\Models;

use App\Models\Enums\OrderStatus;
use App\Models\StateMachines\Order\{
    CancelledOrderState,
    ConfirmedOrderState,
    DeclinedOrderState,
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
use Laravel\Scout\Searchable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Order extends Model implements HasMedia
{
    use HasFactory;
    use Addressable;
    use Searchable;
    use InteractsWithMedia;

    protected $fillable = [
        'user_id',
        'total_price',
        'status',
        'ordered_at',
        'sent_to_erp_at',
        'shipping_cost',
        'decline_reason',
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

    public function toSearchableArray(): array
    {
        return [
            'id' => '',
            'users.name' => '',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('offerFiles')
            ->acceptsMimeTypes(['application/pdf', 'image/jpeg', 'image/png'])
            ->useDisk('do');
    }

    public function totalPrice(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value / 100,
            set: fn ($value) => $value * 100,
        );
    }

    public function shippingCost(): Attribute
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
            OrderStatus::DECLINED => new DeclinedOrderState($this),
            OrderStatus::PROCESSED => new ProcessedOrderState($this),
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

    public function scopeSearch(Builder $query, string $search)
    {
        $ids = self::search($search)
            ->query(function ($query) {
                $query->join('users', 'users.id', '=', 'orders.user_id')
                    ->select(['users.name', 'users.id']);
            })
            ->get()
            ->pluck('id')
            ->toArray();

        $orders = array_map(function ($item) {
            return "id = {$item} desc";
        }, $ids);
        $rawOrder = implode(', ', $orders);

        return $query->whereIn('id', $ids)->orderByRaw($rawOrder);
    }
}
