<?php

use App\Jobs\SendOrderToERPSystemJob;
use App\Mail\OrderFinalizedMail;
use App\Models\Address;
use App\Models\Enums\AddressType;
use App\Models\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Organization;
use App\Notifications\OrderConfirmationNotification;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia;

it('should confirm the activeOrder', function () {
    $admin = createAdmin();
    $anotherUser = createPartner();
    $organization = Organization::factory()
        ->hasUsers()
        ->has(Address::factory([
            'type' => AddressType::BILLING,
        ]))
        ->create();

    $activeOrder = Order::factory()
        ->for($organization->users->first())
        ->create([
            'status' => OrderStatus::DRAFT,
        ]);

    $this->assertDatabaseCount('addresses', 1);

    Bus::fake();
    Notification::fake();
    Mail::fake();
    $this->actingAs($anotherUser)
        ->post(route('orders.store'), [
            'requestedCreditAmount' => 0,
            'hasDifferentShippingAddress' => false,
        ])
        ->assertForbidden();

    $this->actingAs($organization->users->first())
        ->post(route('orders.store'), [
            'requestedCreditAmount' => 0,
            'hasDifferentShippingAddress' => false,
        ])
        ->assertRedirect();

    expect($activeOrder->fresh()->status)->toBe(OrderStatus::CONFIRMED);

    Notification::assertSentTo(
        notifiable: $organization->users->first(),
        notification: OrderConfirmationNotification::class
    );

    Mail::assertQueued(
        OrderFinalizedMail::class,
        function ($mail) use ($activeOrder) {
            return $mail->hasTo(config('mail.shop_email_address')) &&
                $mail->order->is($activeOrder);
        }
    );

    Bus::assertDispatched(SendOrderToERPSystemJob::class);
});

it('should create an order billing and shipping address from an organization address', function () {
    $organization = Organization::factory()
        ->hasUsers()
        ->has(Address::factory([
            'type' => AddressType::BILLING,
        ]))
        ->create();

    $activeOrder = Order::factory()
        ->for($organization->users->first())
        ->create([
            'status' => OrderStatus::DRAFT,
        ]);

    $this->assertDatabaseCount('addresses', 1);

    Event::fake();
    $this->actingAs($organization->users->first())
        ->post(route('orders.store'), [
            'requestedCreditAmount' => 0,
            'hasDifferentShippingAddress' => false,
        ])
        ->assertRedirect();

    $this->assertDatabaseCount('addresses', 3);
    expect($activeOrder->fresh()->addresses()->count())->toBe(2);
    expect($activeOrder->fresh()->billingAddress)->not->toBeNull();
    expect($activeOrder->fresh()->shippingAddress)->not->toBeNull();
});

it('should create a different shipping address', function () {
    $organization = Organization::factory()
        ->hasUsers()
        ->has(Address::factory([
            'type' => AddressType::BILLING,
        ]))
        ->create();

    $activeOrder = Order::factory()
        ->for($organization->users->first())
        ->create([
            'status' => OrderStatus::DRAFT,
        ]);

    $this->assertDatabaseCount('addresses', 1);

    Event::fake();
    $this->actingAs($organization->users->first())
        ->post(route('orders.store'), [
            'requestedCreditAmount' => 100,
            'hasDifferentShippingAddress' => true,
            'name' => fake()->name,
            'street' => fake()->streetAddress,
            'zipCode' => fake()->postcode,
            'city' => $city = fake()->city,
            'state' => fake()->state,
            'country' => fake()->country,
            'phone' => fake()->phoneNumber,
            'email' => $email = fake()->email,
        ])
        ->assertRedirect();

    $this->assertDatabaseCount('addresses', 3);
    expect($activeOrder->fresh()->addresses()->count())->toBe(2);

    expect($activeOrder->fresh()->shippingAddress)
        ->toBeInstanceOf(Address::class)
        ->city->toBe($city)
        ->email->toBe($email);
});

it('should show the order', function () {
    $anotherUser = createPartner();
    $organization = Organization::factory()
        ->hasUsers()
        ->has(Address::factory([
            'type' => AddressType::BILLING,
        ]))
        ->create();

    $activeOrder = Order::factory()
        ->for($organization->users->first())
        ->create([
            'status' => OrderStatus::DRAFT,
        ]);

    $this->actingAs($anotherUser)
        ->get(route('orders.show', $activeOrder))
        ->assertForbidden();

    $this->actingAs($organization->users->first())
        ->get(route('orders.show', $activeOrder))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Order/Show')
            ->has('order'));
});
