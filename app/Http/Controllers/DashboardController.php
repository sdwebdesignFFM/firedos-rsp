<?php

namespace App\Http\Controllers;

use App\Http\Resources\ERPCustomerResource;
use App\Http\Resources\ERPOpenQuotationResource;
use App\Http\Resources\ERPProjectResource;
use App\Http\Resources\ERPScheduledOrderResource;
use App\Http\Resources\SalesRepresentativeResource;
use App\Models\Enums\ProjectPhase;
use App\Models\Enums\ProjectStatus;
use App\Models\Enums\RoleType;
use App\Models\ERP\ERPCustomer;
use App\Models\ERP\ERPOpenQuotation;
use App\Models\ERP\ERPProject;
use App\Models\ERP\ERPScheduledOrder;
use App\Models\ERP\ERPScheduledOrderTest;
use App\Models\SalesRepresentative;
use Illuminate\Http\Request;
use Illuminate\Support\Number;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $user = request()->user()->load('organization');

        if ($user->hasRole(RoleType::PARTNER)) {
            $erpId = $user->organization->erp_id;

            if (! $erpId) {
                return inertia('Dashboard/Index', []);
            }
        }

        if ($user->hasRole([RoleType::ADMIN, RoleType::STAFF])) {
            $erpId = $request->erpId ?? null;
        }

        return inertia('Dashboard/Index', [
            'scheduledOrders' => Inertia::defer(
                fn() => ERPScheduledOrderResource::collection(
                    ERPScheduledOrder::query()
                        ->openOrders()
                        ->when($erpId, function ($query) use ($erpId) {
                            return $query->where('CUSTOMER', $erpId);
                        })
                        ->when($request->salesRepresentative, function ($query) use ($request) {
                            return $query->where('SALDEPT', $request->salesRepresentative);
                        })
                        ->with(['items' => function ($query) {
                            $query->onlyOpenItems();
                        }, 'erpCustomer'])
                        ->latest('DOCNUM')
                        ->paginate(
                            perPage: 5,
                            pageName: 'scheduledOrdersPage',
                        )->withQueryString()
                )
            ),
            'openQuotations' => Inertia::defer(fn() => ERPOpenQuotationResource::collection(
                ERPOpenQuotation::query()
                    ->when($erpId, function ($query) use ($erpId) {
                        return $query->where('CUSTOMER', $erpId);
                    })
                    ->when($request->salesRepresentative, function ($query) use ($request) {
                        return $query->where('SALDEP', $request->salesRepresentative);
                    })
                    ->with(['items'])
                    ->latest('DOCNUM')
                    ->paginate(
                        perPage: 5,
                        pageName: 'openQuotationsPage',
                    )->withQueryString()
            )),
            'salesYtd' => Number::currency(ERPScheduledOrderTest::query()
                ->when($erpId, function ($query) use ($erpId) {
                    return $query->where('CUSTOMER', $erpId);
                })
                ->openOrders()
                ->when($request->salesRepresentative, function ($query) use ($request) {
                    return $query->where('SALDEPT', $request->salesRepresentative);
                })
                ->whereYear('VALIDFROM', now()->year)
                ->sum('GRANDTOTAL'), 'EUR'),
            'pendingTurnover' => Number::currency(ERPScheduledOrder::query()
                ->when($erpId, function ($query) use ($erpId) {
                    return $query->where('CUSTOMER', $erpId);
                })
                ->when($request->salesRepresentative, function ($query) use ($request) {
                    return $query->where('SALDEPT', $request->salesRepresentative);
                })
                ->where('ORDSTAT', '<=', 1)
                ->sum('GRANDTOTAL'), 'EUR'),
            'validQuotationCount' => ERPOpenQuotation::query()
                ->when($erpId, function ($query) use ($erpId) {
                    return $query->where('CUSTOMER', $erpId);
                })
                ->when($request->salesRepresentative, function ($query) use ($request) {
                    return $query->where('SALDEP', $request->salesRepresentative);
                })
                ->valid()
                ->count(),
            'validQuotationPossibleTurnover' => Number::currency(ERPOpenQuotation::query()
                ->when($erpId, function ($query) use ($erpId) {
                    return $query->where('CUSTOMER', $erpId);
                })
                ->when($request->salesRepresentative, function ($query) use ($request) {
                    return $query->where('SALDEP', $request->salesRepresentative);
                })
                ->valid()
                ->sum('GRANDTOTAL'), 'EUR'),
            'salesRepresentatives' => SalesRepresentativeResource::collection(
                SalesRepresentative::query()
                    ->orderBy('DEPTNAME')
                    ->get()
            ),
            'customers' => ERPCustomerResource::collection(
                ERPCustomer::query()
                    ->when($erpId, function ($query) use ($erpId) {
                        return $query->where('customer_id', $erpId);
                    })
                    ->when($request->salesRepresentative, function ($query) use ($request) {
                        return $query->where('sales_department', $request->salesRepresentative);
                    })
                    ->orderBy('name')
                    ->get()
            ),
            'erpProjects' => $user->hasRole(RoleType::ADMIN) ? Inertia::defer(
                fn() => ERPProjectResource::collection(
                    ERPProject::query()
                        ->active()
                        ->when($erpId, function ($query) use ($erpId) {
                            return $query->where('CLIENT', $erpId);
                        })
                        ->when($request->projectStatus, function ($query) use ($request) {
                            return $query->where('STATUS', $request->projectStatus);
                        })
                        ->when($request->projectPhase, function ($query) use ($request) {
                            return $query->where('PHASE', $request->projectPhase);
                        })
                        ->with('erpCustomer')
                        ->latest('CREATEDAT')
                        ->paginate(
                            perPage: 7,
                            pageName: 'erpProjectsPage',
                        )->withQueryString()
                )
            ) : null,
            'projectStatuses' => $user->hasRole(RoleType::ADMIN) ? ProjectStatus::values() : [],
            'projectPhases' => $user->hasRole(RoleType::ADMIN) ? ProjectPhase::values() : [],
        ]);
    }
}
