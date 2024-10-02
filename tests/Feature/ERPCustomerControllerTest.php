<?php

use App\Models\ERP\ERPCustomer;
use App\Models\Organization;

use function Pest\Laravel\actingAs;

it('can fetch customers from ERP system', function () {
    $admin = createAdmin();
    $staff = createStaff();
    $partner = createPartner();

    actingAs($partner)
        ->getJson(route('erp.customers.index'))
        ->assertForbidden();

    actingAs($staff)
        ->getJson(route('erp.customers.index'))
        ->assertOk();

    actingAs($admin)
        ->getJson(route('erp.customers.index'))
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'customer_id',
                    'organization' => [
                        'name'
                    ]
                ],
            ],
        ])
        ->assertOk();
});
