<?php

use App\Http\Controllers\DashboardController;
use App\Models\Enums\ERPScheduledOrderStatus;
use App\Models\ERP\ERPScheduledOrder;
use Inertia\Inertia;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\withHeaders;

covers(DashboardController::class);

it('can get cached scheduled orders', function () {
    $admin = createAdmin();
    $orders = ERPScheduledOrder::factory()->count(10)->create([
        'ORDSTAT' => ERPScheduledOrderStatus::OPEN,
    ]);

    actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Dashboard/Index'));

    // Mock the deferred inertia request
    withHeaders([
        'X-Inertia' => 'true',
        'X-Inertia-Partial-Component' => 'Dashboard/Index',
        'X-Inertia-Partial-Data' => implode(',', ['scheduledOrders']),
        'X-Inertia-Version' => Inertia::getVersion(),
    ])
        ->get(route('dashboard'))
        ->assertJsonCount(5, 'props.scheduledOrders.data');
});

it('can get dashboard for partner', function () {
    $partner = createPartner();

    $orders = ERPScheduledOrder::factory()->count(10)->create([
        'ORDSTAT' => ERPScheduledOrderStatus::OPEN,
    ]);
    $orderForPartner = ERPScheduledOrder::factory(3)->create([
        'CUSTOMER' => $partner->organization->erp_id,
        'ORDSTAT' => ERPScheduledOrderStatus::OPEN,
    ]);

    actingAs($partner)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Dashboard/Index'));

    // Mock the deferred inertia request
    withHeaders([
        'X-Inertia' => 'true',
        'X-Inertia-Partial-Component' => 'Dashboard/Index',
        'X-Inertia-Partial-Data' => implode(',', ['scheduledOrders']),
        'X-Inertia-Version' => Inertia::getVersion(),
    ])
        ->get(route('dashboard'))
        ->assertJsonCount(3, 'props.scheduledOrders.data');
});

it('can filter scheduled orders by erp id for non partner users', function () {
    $admin = createAdmin();

    // Create a valid ERP customer
    $erpCustomer = \App\Models\ERP\ERPCustomer::factory()->create();

    $order = ERPScheduledOrder::factory()->create([
        'CUSTOMER' => $erpCustomer->customer_id,
        'ORDSTAT' => ERPScheduledOrderStatus::OPEN,
    ]);

    $otherOrders = ERPScheduledOrder::factory()->count(10)->create([
        'ORDSTAT' => ERPScheduledOrderStatus::OPEN,
    ]);

    actingAs($admin)
        ->get(route('dashboard', ['erpId' => $order->CUSTOMER]))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Dashboard/Index'));

    // Mock the deferred inertia request
    withHeaders([
        'X-Inertia' => 'true',
        'X-Inertia-Partial-Component' => 'Dashboard/Index',
        'X-Inertia-Partial-Data' => implode(',', ['scheduledOrders']),
        'X-Inertia-Version' => Inertia::getVersion(),
    ])
        ->get(route('dashboard', ['erpId' => $order->CUSTOMER]))
        ->assertJsonCount(1, 'props.scheduledOrders.data');
});
