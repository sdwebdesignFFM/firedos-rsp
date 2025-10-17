<?php

use App\Models\Enums\OrderStatus;
use App\Models\File;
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

it('should update the quantity if a product is added to the order again', function () {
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

    $this->actingAs($user)
        ->post(route('order-items.store', $order), [
            'productId' => $product->id,
            'quantity' => 2,
        ])
        ->assertRedirect();

    $this->assertDatabaseCount('orders', 1);
    $this->assertDatabaseCount('order_items', 1);

    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 3,
    ]);

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'user_id' => $user->id,
        'status' => OrderStatus::DRAFT,
    ]);
});

it('should not update the quantity of the product is digital', function () {
    $user = User::factory()->create();

    $order = Order::factory()->create([
        'user_id' => $user->id,
        'status' => OrderStatus::DRAFT,
    ]);
    $file = File::factory()->create();
    $product = Product::factory()->create([
        'file_id' => $file->id,
    ]);

    $this->actingAs($user)
        ->post(route('order-items.store', $order), [
            'productId' => $product->id,
            'quantity' => 1,
        ])
        ->assertRedirect();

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

it('can update an order item', function () {
    $user = User::factory()->create();

    $order = Order::factory()->create([
        'user_id' => $user->id,
        'status' => OrderStatus::DRAFT,
    ]);

    $product = Product::factory()->create();

    $orderItem = $order->orderItems()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'price_at_time_of_purchase' => $product->price,
    ]);

    $this->actingAs($user)
        ->put(route('order-items.update', $orderItem), [
            'quantity' => 2,
        ])
        ->assertRedirect();

    $this->assertDatabaseCount('orders', 1);
    $this->assertDatabaseCount('order_items', 1);

    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'user_id' => $user->id,
        'status' => OrderStatus::DRAFT,
    ]);
});

it('should delete an order item if the quantity is set to 0', function () {
    $user = User::factory()->create();

    $order = Order::factory()->create([
        'user_id' => $user->id,
        'status' => OrderStatus::DRAFT,
    ]);

    $product = Product::factory()->create();

    $orderItem = $order->orderItems()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'price_at_time_of_purchase' => $product->price,
    ]);

    $this->actingAs($user)
        ->put(route('order-items.update', $orderItem), [
            'quantity' => 0,
        ])
        ->assertRedirect();

    $this->assertDatabaseCount('orders', 1);
    $this->assertDatabaseCount('order_items', 0);

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'user_id' => $user->id,
        'status' => OrderStatus::DRAFT,
    ]);
});

it('can delete an order item', function () {
    $user = User::factory()->create();

    $order = Order::factory()->create([
        'user_id' => $user->id,
        'status' => OrderStatus::DRAFT,
    ]);

    $product = Product::factory()->create();

    $orderItem = $order->orderItems()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'price_at_time_of_purchase' => $product->price,
    ]);

    $this->actingAs($user)
        ->delete(route('order-items.destroy', $orderItem))
        ->assertRedirect();

    $this->assertDatabaseCount('orders', 1);
    $this->assertDatabaseCount('order_items', 0);

    $this->assertDatabaseMissing('order_items', [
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
