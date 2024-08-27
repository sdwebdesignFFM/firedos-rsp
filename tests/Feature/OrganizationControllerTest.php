<?php

use App\Models\ERP\ERPCustomer;
use App\Models\Organization;

use function Pest\Laravel\assertNotSoftDeleted;
use function Pest\Laravel\assertSoftDeleted;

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

it('should store an organization with an address', function () {
    $customerFromERP = ERPCustomer::factory()->create();

    $admin = createAdmin();

    $data = [
        'customerId' => $customerFromERP->CUSTOMER,
    ];

    $this->actingAs($admin)
        ->post(route('organizations.store'), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('organizations', [
        'name' => $customerFromERP->NAME1,
        'erp_id' => $customerFromERP->CUSTOMER,
    ]);

    $this->assertDatabaseCount('addresses', 1);
    $this->assertDatabaseHas('addresses', [
        'street' => $customerFromERP->ADDRESSLINE1,
        'zip_code' => $customerFromERP->ZIPSTREET,
        'city' => $customerFromERP->CITY,
        'phone' => $customerFromERP->TELNUM,
        'email' => $customerFromERP->TLXNUM,
    ]);
});

it('should delete an organization', function () {
    $admin = createAdmin();
    $organization = Organization::factory()->create();

    $this->actingAs($admin)
        ->delete(route('organizations.destroy', $organization))
        ->assertNoContent();

    assertSoftDeleted('organizations', [
        'id' => $organization->id,
    ]);
});

it('should not delete an organization with users', function () {
    $admin = createAdmin();
    $organization = Organization::factory()
        ->hasUsers(1)
        ->create();

    $this->actingAs($admin)
        ->delete(route('organizations.destroy', $organization))
        ->assertNoContent();

    assertNotSoftDeleted('organizations', [
        'id' => $organization->id,
    ]);
});
