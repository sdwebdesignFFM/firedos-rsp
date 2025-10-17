<?php

namespace App\Models;

use App\Models\Enums\OrderStatus;
use App\Models\StateMachines\Order\AcceptedOrderState;
use App\Models\StateMachines\Order\CancelledOrderState;
use App\Models\StateMachines\Order\ConfirmedOrderState;
use App\Models\StateMachines\Order\DeclinedOrderState;
use App\Models\StateMachines\Order\DiscardedOrderState;
use App\Models\StateMachines\Order\DraftOrderState;
use App\Models\StateMachines\Order\OrderStateContract;
use App\Models\StateMachines\Order\PendingOrderState;
use App\Models\StateMachines\Order\ProcessingOrderState;
use App\Models\Traits\Addressable;
use App\Observers\OrderObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Scout\Searchable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[ObservedBy(OrderObserver::class)]
class Order extends Model implements HasMedia
{
    use Addressable;
    use HasFactory;
    use InteractsWithMedia;
    use Searchable;

    protected $fillable = [
        'user_id',
        'total_price',
        'discount',
        'status',
        'ordered_at',
        'sent_to_erp_at',
        'shipping_cost',
        'shipped_at',
        'decline_reason',
    ];

    protected $casts = [
        'status' => OrderStatus::class,
        'ordered_at' => 'datetime',
        'sent_to_erp_at' => 'datetime',
        'shipped_at' => 'datetime',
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

        $this->addMediaCollection('orderConfirmationFiles')
            ->acceptsMimeTypes(['application/pdf', 'image/jpeg', 'image/png'])
            ->useDisk('do');

        $this->addMediaCollection('invoices')
            ->acceptsMimeTypes(['application/pdf', 'image/jpeg', 'image/png'])
            ->useDisk('do');

        $this->addMediaCollection('shippingDocuments')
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

    public function discount(): Attribute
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

    public function payableAmount(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => min(
                $attributes['total_price'] / 100 - $attributes['discount'] / 100,
                $attributes['total_price'] / 100
            ),
        );
    }

    public function state(): OrderStateContract
    {
        return match ($this->status) {
            OrderStatus::DRAFT => new DraftOrderState($this),

            OrderStatus::CONFIRMED => new ConfirmedOrderState($this),

            OrderStatus::PENDING => new PendingOrderState($this),
            OrderStatus::DECLINED => new DeclinedOrderState($this),
            OrderStatus::ACCEPTED => new AcceptedOrderState($this),

            OrderStatus::PROCESSING => new ProcessingOrderState($this),

            OrderStatus::CANCELLED => new CancelledOrderState($this),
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
        return ! is_null($this->sent_to_erp_at);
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
