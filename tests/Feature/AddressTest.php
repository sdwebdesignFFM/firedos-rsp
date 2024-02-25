<?php

use App\Models\Address;
use App\Models\Order;
use App\Models\Organization;

it('belongs to an organization', function () {
    $address = Address::factory()
        ->for(Organization::factory(), 'addressable')
        ->create();

    expect($address->addressable)
        ->toBeInstanceOf(Organization::class);
});

it('belongs to an order', function () {
    $address = Address::factory()
        ->for(Order::factory(), 'addressable')
        ->create();

    expect($address->addressable)
        ->toBeInstanceOf(Order::class);
});
