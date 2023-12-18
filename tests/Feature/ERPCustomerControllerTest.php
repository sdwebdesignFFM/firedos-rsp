<?php

use App\Models\ERP\ERPCustomer;
use App\Models\Organization;

it('can fetch customers from ERP system', function () {
    $admin = createAdmin();
    $staff = createStaff();
    $partner = createPartner();

    $this->actingAs($partner)
        ->getJson(route('erp.customers.index'))
        ->assertForbidden();

    $this->actingAs($staff)
        ->getJson(route('erp.customers.index'))
        ->assertOk();

    $this->actingAs($admin)
        ->getJson(route('erp.customers.index'))
        ->assertOk();
});

it('should flag customers as is_active which do have an organizations account', function () {
    $erpCustomer = ERPCustomer::factory()->create();
    $organization = Organization::factory()->create([
        'erp_id' => $erpCustomer->CUSTOMER,
    ]);

    $otherErpCustomers = ERPCustomer::factory(5)->create();

    $admin = createAdmin();

    $response = $this->actingAs($admin)
        ->getJson(route('erp.customers.index'))
        ->assertOk()
        ->assertJsonFragment([
            'is_active' => true,
        ]);

    expect($response->json('data'))->toHaveCount(6)
        ->each->toHaveKeys([
            'id',
            'company_name',
            'is_active',
        ]);
});
