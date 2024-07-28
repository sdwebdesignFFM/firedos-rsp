<?php

use App\Models\Enums\OrderStatus;
use App\Models\Order;
use App\Notifications\NewOfferNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;

it('confirms the order', function () {
    $admin = createAdmin();
    $partner = createPartner();

    $order = Order::factory()->create([
        'status' => OrderStatus::PENDING,
    ]);

    expect($order)
        ->status->toBe(OrderStatus::PENDING)
        ->shippingCost->toBe(0);

    $data = [
        'shippingCost' => 100,
        'offerFiles' => [
            UploadedFile::fake()->image('offer1.pdf'),
            UploadedFile::fake()->image('offer2.jpg'),
        ],
    ];

    Notification::fake();
    $this->actingAs($partner)
        ->post(route('orders.confirm', $order->id), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->post(route('orders.confirm', $order->id), $data)
        ->assertRedirect();

    expect($order->refresh())
        ->status->toBe(OrderStatus::CONFIRMED)
        ->shipping_cost->toBe(100);

    expect($order->media->count())->toBe(2);

    Notification::assertSentTo($order->user, NewOfferNotification::class);
});
