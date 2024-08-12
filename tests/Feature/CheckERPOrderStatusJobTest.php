<?php

use App\Jobs\CheckERPOrderStatusJob;
use App\Models\Enums\OrderStatus;
use App\Models\ERPOrderHead;
use App\Models\Order;

it('should update the status of the order if the status of the order in the orders table is different from the status of the order in the ERPOrderHead table', function () {
    $order = Order::factory()->create([
        'status' => OrderStatus::DRAFT,
    ]);
    $erpOrderHead = ERPOrderHead::factory()->create([
        'ORDERNUM' => $order->id,
        'STATUS' => OrderStatus::CONFIRMED,
    ]);

    CheckERPOrderStatusJob::dispatchSync();

    expect($order->refresh()->status)->toBe(OrderStatus::CONFIRMED);
})->skip();

it('should not change the status if the wrong status is given', function () {
    $order = Order::factory()->create([
        'status' => OrderStatus::PENDING,
    ]);
    $erpOrderHead = ERPOrderHead::factory()->create([
        'ORDERNUM' => $order->id,
        'STATUS' => OrderStatus::SHIPPED,
    ]);

    CheckERPOrderStatusJob::dispatchSync();

    expect($order->refresh()->status)->toBe(OrderStatus::PENDING);
});
