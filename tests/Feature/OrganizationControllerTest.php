<?php

use App\Models\ERP\ERPCustomer;

it('should list organizations', function () {
    $user = createAdmin();

    $this->actingAs($user)
        ->getJson(route('organizations.index'))
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
});

it('should store an organization', function () {
    $customerFromERP = ERPCustomer::factory()->create();

    $admin = createAdmin();
    $staff = createStaff();
    $partner = createPartner();

    $data = [
        'customerId' => $customerFromERP->CUSTOMER,
    ];

    $this->actingAs($partner)
        ->post(route('organizations.store'), $data)
        ->assertForbidden();

    $this->actingAs($staff)
        ->post(route('organizations.store'), $data)
        ->assertRedirect();

    $this->actingAs($admin)
        ->post(route('organizations.store'), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('organizations', [
        'name' => $customerFromERP->NAME1,
        'erp_id' => $customerFromERP->CUSTOMER,
    ]);
});
