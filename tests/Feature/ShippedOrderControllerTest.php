<?php

use App\Models\Enums\OrderStatus;
use App\Models\Order;
use App\Notifications\OrderShippedNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;

it('can ship an order', function () {
    $admin = createAdmin();
    $partner = createPartner();
    $order = Order::factory()->create([
        'status' => OrderStatus::PROCESSING,
    ]);

    $data = [
        'invoice' => UploadedFile::fake()->create('invoice.pdf'),
        'shippingDocuments' => [
            UploadedFile::fake()->create('shipping_document_1.pdf'),
            UploadedFile::fake()->create('shipping_document_2.pdf'),
        ],
        'shippingDate' => now()->format('Y-m-d'),
    ];

    Notification::fake();

    $this->actingAs($partner)
        ->post(route('orders.ship', $order), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->post(route('orders.ship', $order), $data)
        ->assertRedirect();

    expect($order->refresh())
        ->status->toBe(OrderStatus::SHIPPED)
        ->shipped_at->not->toBeNull()
        ->media->count()->toBe(3);

    Notification::assertSentTo(
        $order->user,
        OrderShippedNotification::class
    );
});
