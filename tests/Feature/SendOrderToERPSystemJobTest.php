<?php

use App\Jobs\SendOrderToERPSystemJob;
use App\Models\Address;
use App\Models\Enums\AddressType;
use App\Models\ERPOrderHead;
use App\Models\ERPOrderItem;
use App\Models\Order;
use App\Models\OrderItem;

it('should not send an already sent order to the ERP system ', function () {
    $order = Order::factory()->create([
        'sent_to_erp_at' => now()
    ]);

    $this->mock(SendOrderToERPSystemJob::class, function ($mock) use ($order) {
        $mock->shouldReceive('createERPOrderHead')->never();
    });

    SendOrderToERPSystemJob::dispatch($order);
});

it('should send order to ERP system', function () {
    $this->withoutExceptionHandling();
    $order = Order::factory()
        ->has(OrderItem::factory()->count(3))
        ->has(Address::factory([
            'type' => AddressType::SHIPPING
        ]), 'shippingAddress')
        ->create([
            'sent_to_erp_at' => null,
            'ordered_at' => now(),
        ]);
    expect($order->orderItems()->count())->toBe(3);

    SendOrderToERPSystemJob::dispatchSync($order);
    expect(ERPOrderHead::where('ORDERNUM', $order->id)->exists())->toBeTrue();
    expect(ERPOrderItem::where('ORDERNUM', $order->id)->count())->toBe(3);
});
