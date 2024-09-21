<?php

use App\Http\Controllers\DashboardController;
use App\Models\ERP\ERPReadyShipmentItem;
use App\Models\ERP\ERPScheduledOrder;
use Illuminate\Support\Facades\Artisan;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\actingAs;

covers(DashboardController::class);

it('can get cached scheduled orders', function () {
    $admin = createAdmin();
    $orders = ERPScheduledOrder::factory()->count(10)->create();
    $items = ERPReadyShipmentItem::factory()->count(10)->create();

    Artisan::call('erp:sync');

    actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn(AssertableInertia $page) => $page
            ->component('Dashboard/Index')
            ->has('scheduledOrders.data', 5)
            ->has('readyShipmentItems.data', 5));
});

it('can get dashboard for partner', function () {
    $partner = createPartner();

    $orders = ERPScheduledOrder::factory()->count(10)->create();
    $orderForPartner = ERPScheduledOrder::factory(3)->create([
        'customer_id' => $partner->organization->erp_id,
    ]);

    $items = ERPReadyShipmentItem::factory()->count(10)->create();
    $itemsForPartner = ERPReadyShipmentItem::factory(2)->create([
        'customer_id' => $partner->organization->erp_id,
    ]);

    Artisan::call('erp:sync');

    actingAs($partner)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn(AssertableInertia $page) => $page
            ->component('Dashboard/Index')
            ->has('scheduledOrders.data', 3)
            ->has('readyShipmentItems.data', 2)
            ->etc());
});
