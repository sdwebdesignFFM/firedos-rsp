<?php

use App\Models\Enums\OrderStatus;
use App\Models\Order;

it('should list all processed orders', function () {
    $admin = createAdmin();
    $partner = createPartner();

    $orders = Order::factory(5)->create([
        'status' => OrderStatus::PENDING,
    ]);

    $draftOrders = Order::factory(5)->create([
        'status' => OrderStatus::DRAFT,
    ]);

    $this->actingAs($partner)
        ->getJson(route('processed-orders.index'))
        ->assertForbidden();

    $this->actingAs($admin)
        ->getJson(route('processed-orders.index'))
        ->assertOk()
        ->assertJsonCount(5, 'data');
});
