<?php

use App\Mail\OfferDeclinedMail;
use App\Models\Enums\OrderStatus;
use App\Models\Order;
use App\Notifications\NewOfferNotification;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

it('confirms the order', function () {
    $admin = createAdmin();
    $partner = createPartner();

    $order = Order::factory()->create([
        'status' => OrderStatus::CONFIRMED,
    ]);

    expect($order)
        ->status->toBe(OrderStatus::CONFIRMED)
        ->shippingCost->toBe(0);

    $data = [
        'shippingCost' => 100,
        'offerFiles' => [
            UploadedFile::fake()->image('offer1.pdf'),
            UploadedFile::fake()->image('offer2.jpg'),
        ],
    ];

    Notification::fake();
    Storage::fake('do');
    $this->actingAs($partner)
        ->post(route('orders.create-offer', $order->id), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->post(route('orders.create-offer', $order->id), $data)
        ->assertRedirect();

    expect($order->refresh())
        ->status->toBe(OrderStatus::PENDING)
        ->shipping_cost->toBe(100);

    expect($order->media->count())->toBe(2);

    Notification::assertSentTo($order->user, NewOfferNotification::class);
});

it('declines the order', function () {
    $admin = createAdmin();
    $partner = createPartner();

    $order = Order::factory()->create([
        'status' => OrderStatus::PENDING,
    ]);

    Storage::fake('do');
    $media = $order->addMedia(UploadedFile::fake()->image('offer.pdf'))
        ->toMediaCollection('offerFiles');

    expect($order)
        ->status->toBe(OrderStatus::PENDING)
        ->media->count()->toBe(1);


    $data = [
        'reason' => 'I do not want that.',
    ];

    Mail::fake();
    $this->actingAs($partner)
        ->delete(route('orders.decline', $order->id), $data)
        ->assertForbidden();

    $this->actingAs($admin)
        ->delete(route('orders.decline', $order->id), $data)
        ->assertRedirect();

    expect($order->refresh())
        ->status->toBe(OrderStatus::DECLINED)
        ->decline_reason->toBe('I do not want that.')
        ->media->count()->toBe(0);

    Mail::assertQueued(OfferDeclinedMail::class, config('mail.shop_email_address'));
});
