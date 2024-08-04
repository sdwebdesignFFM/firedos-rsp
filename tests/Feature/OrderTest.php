<?php

use App\Models\Address;
use App\Models\Enums\AddressType;
use App\Models\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

it('casts status to OrderStatus', function () {
    $order = Order::factory()->create([
        'status' => OrderStatus::PENDING,
    ]);

    expect($order->status)->toBe(OrderStatus::PENDING);
});

it('defaults status to pending', function () {
    $order = Order::factory()->create();

    expect($order->status)->toBe(OrderStatus::DRAFT);
});

it('should store the total price in cents', function () {
    $order = Order::factory()->create([
        'total_price' => 10.50,
    ]);

    expect(DB::table('orders')->first()->total_price)->toBe(1050);
    expect($order->total_price)->toBe(10.50);
});

it('should store the shipping cost in cents', function () {
    $order = Order::factory()->create([
        'shipping_cost' => 10.50,
    ]);

    expect(DB::table('orders')->first()->shipping_cost)->toBe(1050);
    expect($order->shipping_cost)->toBe(10.50);
});

it('belongs to a user', function () {
    $order = Order::factory()->create();

    expect($order->user)->toBeInstanceOf(User::class);
});

it('has many order items', function () {
    $order = Order::factory()->hasOrderItems(3)->create();

    expect($order->orderItems)
        ->toHaveCount(3)
        ->each->toBeInstanceOf(OrderItem::class);
});

it('has a shipping address', function () {
    $order = Order::factory()
        ->has(Address::factory([
            'type' => AddressType::SHIPPING
        ]), 'addresses')
        ->create();

    expect($order->shippingAddress)->toBeInstanceOf(Address::class);
});

it('can be finalized', function () {
    $order = Order::factory()
        ->has(Address::factory([
            'type' => AddressType::SHIPPING
        ]), 'addresses')
        ->create();

    $order->state()->confirmOrder();

    expect($order->status)->toBe(OrderStatus::PENDING);
});

it('can be discarded', function () {
    $order = Order::factory()->create();

    $order->state()->discard();

    expect($order->status)->toBe(OrderStatus::DISCARDED);
});

it('can be confirmed', function () {
    $order = Order::factory()->create([
        'status' => OrderStatus::PENDING,
    ]);

    $order->state()->processOrder(1000, []);

    expect($order->status)->toBe(OrderStatus::CONFIRMED);
});

it('can be processed', function () {
    $order = Order::factory()->create([
        'status' => OrderStatus::CONFIRMED,
    ]);

    $order->state()->process();

    expect($order->status)->toBe(OrderStatus::PROCESSED);
});

it('can be shipped', function () {
    $order = Order::factory()->create([
        'status' => OrderStatus::PROCESSED,
    ]);

    $order->state()->ship();

    expect($order->status)->toBe(OrderStatus::SHIPPED);
});

it('can be delivered', function () {
    $order = Order::factory()->create([
        'status' => OrderStatus::SHIPPED,
    ]);

    $order->state()->deliver();

    expect($order->status)->toBe(OrderStatus::DELIVERED);
});

it('can be cancelled', function () {
    $order = Order::factory()->create([
        'status' => OrderStatus::PENDING,
    ]);

    $order->state()->cancel();

    expect($order->status)->toBe(OrderStatus::CANCELLED);
});

it('can be returned', function () {
    $order = Order::factory()->create([
        'status' => OrderStatus::DELIVERED,
    ]);

    $order->state()->return();

    expect($order->status)->toBe(OrderStatus::RETURNED);
});

it('can be refunded', function () {
    $order = Order::factory()->create([
        'status' => OrderStatus::RETURNED,
    ]);

    $order->state()->refund();

    expect($order->status)->toBe(OrderStatus::REFUNDED);
});

it('should update the total price', function () {
    $order = Order::factory()->create([
        'total_price' => 0,
    ]);

    $order->updateTotalPrice();

    expect($order->total_price)->toBe(0);

    $product = Product::factory()->create([
        'price' => 10.50,
    ]);

    $order->orderItems()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'price_at_time_of_purchase' => $product->price,
    ]);

    expect($order->fresh()->total_price)->toBe(10.50);

    $anotherProduct = Product::factory()->create([
        'price' => 20.86,
    ]);

    $order->orderItems()->create([
        'product_id' => $anotherProduct->id,
        'quantity' => 12,
        'price_at_time_of_purchase' => $anotherProduct->price,
    ]);

    expect($order->fresh()->total_price)->toBe(
        $product->price + $anotherProduct->price * 12
    );
});

it('should list all non draft orders', function () {
    $draftOrders = Order::factory()->count(3)->create([
        'status' => OrderStatus::DRAFT,
    ]);
    $nonDraftOrders = Order::factory()->count(2)->create([
        'status' => OrderStatus::PENDING,
    ]);

    $results = Order::query()->withoutDrafts()->get();

    expect($results)->toHaveCount(2);
});

it('should check if the order was sent to ERP', function () {
    $order = Order::factory()->create();
    expect($order->isSentToERP())->toBeFalse();

    $order->update(['sent_to_erp_at' => now()]);

    expect($order->fresh()->isSentToERP())->toBeTrue();
});

it('should mark the order as sent to ERP', function () {
    $order = Order::factory()->create();

    $order->markAsSentToERP();

    expect($order->isSentToERP())->toBeTrue();
});
