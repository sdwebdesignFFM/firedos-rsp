<?php

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

it('should store the total price in cents', function () {
    $orderItem = OrderItem::factory()->create([
        'price_at_time_of_purchase' => 10.50,
    ]);

    expect(DB::table('order_items')->first()->price_at_time_of_purchase)->toBe(1050);
    expect($orderItem->price_at_time_of_purchase)->toBe(10.50);
});

it('belongs to an order', function () {
    $orderItem = OrderItem::factory()->create();

    expect($orderItem->order)->toBeInstanceOf(Order::class);
});

it('belongs to a product', function () {
    $orderItem = OrderItem::factory()->create();

    expect($orderItem->product)->toBeInstanceOf(Product::class);
});
