<?php

use App\Actions\CreateOrderItem;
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

    $this->actingAs($user);
    $orderItem = CreateOrderItem::run($product->id, 1);

    expect($orderItem)
        ->order_id->toBe($order->id)
        ->product_id->toBe($product->id);
});

it('should create a new order if none exists', function () {
    $user = User::factory()->create();

    $product = Product::factory()->create();

    $this->actingAs($user);
    $orderItem = CreateOrderItem::run($product->id, 1);

    expect($orderItem)
        ->order_id->not->toBeNull()
        ->product_id->toBe($product->id);
});
