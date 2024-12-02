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
                    'organizationBudgetForCurrentYear',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
});

it('should store an organization', function () {
    $erpCustomer = ERPCustomer::factory()->create();

    $admin = createAdmin();
    $staff = createStaff();
    $partner = createPartner();

    $data = [
        'id' => $erpCustomer->id,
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
        'name' => $erpCustomer->name,
        'erp_id' => $erpCustomer->customer_id,
    ]);
});

it('should store an organization with an address', function () {
    $erpCustomer = ERPCustomer::factory()->create();

    $admin = createAdmin();

    $data = [
        'id' => $erpCustomer->id,
    ];

    $this->actingAs($admin)
        ->post(route('organizations.store'), $data)
        ->assertRedirect();

    $this->assertDatabaseHas('organizations', [
        'name' => $erpCustomer->name,
        'erp_id' => $erpCustomer->customer_id,
    ]);

    $this->assertDatabaseCount('addresses', 1);
    $this->assertDatabaseHas('addresses', [
        'street' => $erpCustomer->street,
        'zip_code' => $erpCustomer->zip_code,
        'city' => $erpCustomer->city,
        'phone' => $erpCustomer->phone,
        'email' => $erpCustomer->email,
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
