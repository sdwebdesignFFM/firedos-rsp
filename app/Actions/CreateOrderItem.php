<?php

namespace App\Actions;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateOrderItem
{
    use AsAction;

    private User $user;

    public function handle(int $productId, int $quantity): OrderItem
    {
        $this->user = auth()->user();
        $order = $this->user->activeOrder;

        if (! $order) {
            $order = $this->createOrder();
        }

        return $this->createOrUpdateOrderItem($productId, $quantity, $order);
    }

    private function createOrder(): Order
    {
        return $this->user->orders()->create([
            'total_price' => 0,
        ]);
    }

    private function createOrUpdateOrderItem(int $productId, int $quantity, Order $order): OrderItem
    {
        $product = Product::findOrFail($productId);
        $orderItem = OrderItem::firstWhere([
            'order_id' => $order->id,
            'product_id' => $productId,
        ]);

        if ($orderItem && ! $product->isDigital()) {
            return tap($orderItem)->update([
                'quantity' => $orderItem->quantity + $quantity,
            ]);
        }

        if ($orderItem && $product->isDigital()) {
            return $orderItem;
        }

        return $order->orderItems()->create([
            'product_id' => $productId,
            'quantity' => $quantity,
            'price_at_time_of_purchase' => $product->price,
        ]);
    }
}
