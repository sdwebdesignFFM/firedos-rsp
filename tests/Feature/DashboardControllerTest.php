<?php

use App\Http\Controllers\DashboardController;
use App\Models\Enums\ERPScheduledOrderStatus;
use App\Models\ERP\ERPScheduledOrder;
use Illuminate\Support\Facades\Artisan;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\actingAs;

covers(DashboardController::class);

it('can get cached scheduled orders', function () {
    $admin = createAdmin();
    $orders = ERPScheduledOrder::factory()->count(10)->create([
        'ORDSTAT' => ERPScheduledOrderStatus::OPEN,
    ]);

    actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn(AssertableInertia $page) => $page
            ->component('Dashboard/Index')
            ->has('scheduledOrders.data', 5));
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
        ->assertInertia(fn(AssertableInertia $page) => $page
            ->component('Dashboard/Index')
            ->has('scheduledOrders.data', 3)
            ->etc());
});
