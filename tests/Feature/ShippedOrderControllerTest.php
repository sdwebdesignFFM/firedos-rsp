<?php

use App\Models\Enums\OrderStatus;
use App\Models\Order;
use App\Notifications\OrderShippedNotification;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

it('can ship an order', function () {
    $admin = createAdmin();
    $partner = createPartner();
    $order = Order::factory()->create([
        'status' => OrderStatus::PROCESSING,
    ]);

    $data = [
        'invoices' => [UploadedFile::fake()->image('invoice.jpg')],
        'shippingDocuments' => [
            UploadedFile::fake()->image('shipping_document_1.jpg'),
            UploadedFile::fake()->image('shipping_document_2.jpg'),
        ],
        'shippingDate' => now()->format('Y-m-d'),
    ];

    Notification::fake();

    Storage::fake('do');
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
