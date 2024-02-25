<?php

use App\Events\OrderFinalized;
use App\Listeners\LogOrderFinalizationListener;
use App\Listeners\NotifyAdminListener;
use App\Listeners\SendOrderConfirmationListener;
use App\Models\Address;
use App\Models\Enums\AddressType;
use App\Models\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Organization;
use Illuminate\Support\Facades\Event;
use Inertia\Testing\AssertableInertia;

it('should finalize the activeOrder', function () {
    $anotherUser = createPartner();
    $organization = Organization::factory()
        ->hasUsers()
        ->has(Address::factory([
            'type' => AddressType::BILLING
        ]))
        ->create();

    $activeOrder = Order::factory()
        ->for($organization->users->first())
        ->create([
            'status' => OrderStatus::DRAFT,
        ]);

    $this->assertDatabaseCount('addresses', 1);

    Event::fake();
    $this->actingAs($anotherUser)
        ->post(route('orders.store'), [
            'hasDifferentShippingAddress' => false
        ])
        ->assertForbidden();

    $this->actingAs($organization->users->first())
        ->post(route('orders.store'), [
            'hasDifferentShippingAddress' => false
        ])
        ->assertRedirect();

    expect($activeOrder->fresh()->status)->toBe(OrderStatus::PENDING);

    Event::assertDispatched(OrderFinalized::class);
    Event::assertListening(OrderFinalized::class, SendOrderConfirmationListener::class);
    Event::assertListening(OrderFinalized::class, NotifyAdminListener::class);
    Event::assertListening(OrderFinalized::class, LogOrderFinalizationListener::class);
});

it('should create an order billing and shipping address from an organization address', function () {
    $organization = Organization::factory()
        ->hasUsers()
        ->has(Address::factory([
            'type' => AddressType::BILLING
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
            'hasDifferentShippingAddress' => false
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
            'type' => AddressType::BILLING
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
            'type' => AddressType::BILLING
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
