<?php

use App\Models\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

it('can add a product to an order', function () {
    $user = User::factory()->create();

    $order = Order::factory()->create([
        'user_id' => $user->id,
        'status' => OrderStatus::DRAFT,
    ]);

    $product = Product::factory()->create();

    $this->actingAs($user)
        ->post(route('order-items.store', $order), [
            'productId' => $product->id,
            'quantity' => 1,
        ])
        ->assertRedirect();

    $this->assertDatabaseCount('orders', 1);
    $this->assertDatabaseCount('order_items', 1);

    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'user_id' => $user->id,
        'status' => OrderStatus::DRAFT,
    ]);
});
