<?php

use App\Models\Address;
use App\Models\Organization;
use App\Models\OrganizationBudget;
use App\Models\User;
use Illuminate\Support\Collection;

it('has many users', function () {
    $organization = Organization::factory()->create();

    $users = User::factory(5)->create([
        'organization_id' => $organization->id,
    ]);

    expect($organization->users)->toHaveCount(5);
    expect($organization->users->first()->id)->toEqual($users->first()->id);
});

it('has many addresses', function () {
    $organization = Organization::factory()
        ->hasAddresses()
        ->create();

    expect($organization->addresses)
        ->toBeInstanceOf(Collection::class)->toHaveCount(1)
        ->first()->toBeInstanceOf(Address::class);
});

it('has many organization budgets', function () {
    $organization = Organization::factory()->create();

    expect($organization->organizationBudgets)
        ->toBeInstanceOf(Collection::class)->toHaveCount(1)
        ->first()->toBeInstanceOf(OrganizationBudget::class);
});

it('should generate a new budget if a organization is created', function () {
    $organization = Organization::factory()->create();

    expect($organization->organizationBudgets)->toHaveCount(1);
});
