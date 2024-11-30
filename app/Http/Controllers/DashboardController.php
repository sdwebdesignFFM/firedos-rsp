<?php

namespace App\Http\Controllers;

use App\Http\Resources\ERPReadyShipmentItemResource;
use App\Http\Resources\ERPScheduledOrderResource;
use App\Http\Resources\ERPOpenQuotationResource;
use App\Models\ERP\ERPReadyShipmentItem;
use App\Models\ERP\ERPScheduledOrder;
use App\Models\ERP\ERPOpenQuotation;
use Illuminate\Http\Request;
use Illuminate\Support\Number;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $user = request()->user()->load('organization');

        if ($user->hasRole('partner')) {
            $erpId = $user->organization->erp_id;

            if (!$erpId) {
                return inertia('Dashboard/Index', []);
            }
        } else {
            $erpId = null;
        }

        return inertia('Dashboard/Index', [
            'scheduledOrders' => ERPScheduledOrderResource::collection(
                ERPScheduledOrder::query()
                    ->openOrders()
                    ->when($erpId, function ($query) use ($erpId) {
                        return $query->where('CUSTOMER', $erpId);
                    })
                    ->with(['items' => function ($query) {
                        $query->onlyOpenItems();
                    }, 'erpCustomer'])
                    ->latest('DOCNUM')
                    ->paginate(
                        perPage: 5,
                        pageName: 'scheduledOrdersPage',
                    )
            ),
            'readyShipmentItems' => ERPReadyShipmentItemResource::collection(
                ERPReadyShipmentItem::query()
                    ->when($erpId, function ($query) use ($erpId) {
                        return $query->where('customer_id', $erpId);
                    })
                    // ->latest('document_number')
                    ->paginate(
                        perPage: 5,
                        pageName: 'readyShipmentItemsPage',
                    )
            ),
            'openQuotations' => ERPOpenQuotationResource::collection(
                ERPOpenQuotation::query()
                    ->when($erpId, function ($query) use ($erpId) {
                        return $query->where('customer_id', $erpId);
                    })
                    ->with(['items'])
                    ->latest('document_number')
                    ->paginate(
                        perPage: 5,
                        pageName: 'openQuotationsPage',
                    )
            ),
            'salesYtd' => Number::currency(ERPScheduledOrder::query()
                ->when($erpId, function ($query) use ($erpId) {
                    return $query->where('CUSTOMER', $erpId);
                })
                ->whereYear('VALIDFROM', now()->year)
                ->sum('GRANDTOTAL'), 'EUR'),
            'pendingTurnover' => Number::currency(ERPScheduledOrder::query()
                ->when($erpId, function ($query) use ($erpId) {
                    return $query->where('CUSTOMER', $erpId);
                })
                ->where('ORDSTAT', '<=', 1)
                ->sum('GRANDTOTAL'), 'EUR'),
        ]);
    }
}
