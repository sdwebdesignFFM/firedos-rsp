<?php

namespace App\Http\Controllers;

use App\Http\Resources\ERPReadyShipmentItemResource;
use App\Http\Resources\ERPScheduledOrderResource;
use App\Models\ERPReadyShipmentItem;
use App\Models\ERPScheduledOrder;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        return inertia('Dashboard/Index', [
            // 'scheduledOrders' => ERPScheduledOrderResource::collection(
            //     ERPScheduledOrder::query()->paginate(5)
            // ),
            // 'readyShipmentItems' => ERPReadyShipmentItemResource::collection(
            //     ERPReadyShipmentItem::query()->paginate(5)
            // ),
        ]);
    }
}
