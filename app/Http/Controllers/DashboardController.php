<?php

namespace App\Http\Controllers;

use App\Actions\Dashboard\GetDashboardFilters;
use App\Actions\Dashboard\GetERPProjects;
use App\Actions\Dashboard\GetOpenQuotations;
use App\Actions\Dashboard\GetQuotationMetrics;
use App\Actions\Dashboard\GetSalesMetrics;
use App\Actions\Dashboard\GetScheduledOrders;
use App\Http\Resources\ERPOpenQuotationResource;
use App\Http\Resources\ERPProjectResource;
use App\Http\Resources\ERPScheduledOrderResource;
use App\Models\Enums\ProjectPhase;
use App\Models\Enums\ProjectStatus;
use App\Models\Enums\RoleType;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $user = request()->user()->load('organization');
        $erpId = null;

        if ($user->hasRole(RoleType::PARTNER)) {
            $erpId = $user->organization->erp_id;

            if (! $erpId) {
                return inertia('Dashboard/Index', []);
            }
        }

        if ($user->hasRole([RoleType::ADMIN, RoleType::STAFF])) {
            // Validate erpId if provided and not empty
            if ($request->filled('erpId')) {
                $request->validate([
                    'erpId' => 'string|exists:erp_customers,customer_id',
                ]);
            }

            // Validate salesRepresentative if provided and not empty
            if ($request->filled('salesRepresentative')) {
                $request->validate([
                    'salesRepresentative' => 'string|exists:sales_representatives,id',
                ]);
            }

            $erpId = $request->erpId ?? null;
        }

        $salesRepresentative = $request->salesRepresentative ?? null;

        // Get sales and quotation metrics
        $salesMetrics = GetSalesMetrics::run($erpId, $salesRepresentative);
        $quotationMetrics = GetQuotationMetrics::run($erpId, $salesRepresentative);

        // Get filters
        $filters = GetDashboardFilters::run($erpId, $salesRepresentative);

        return inertia('Dashboard/Index', [
            'scheduledOrders' => Inertia::defer(
                fn () => ERPScheduledOrderResource::collection(
                    GetScheduledOrders::run($erpId, $salesRepresentative)
                )
            ),
            'openQuotations' => Inertia::defer(
                fn () => ERPOpenQuotationResource::collection(
                    GetOpenQuotations::run($erpId, $salesRepresentative)
                )
            ),
            'salesYtd' => $salesMetrics['salesYtd'],
            'pendingTurnover' => $salesMetrics['pendingTurnover'],
            'validQuotationCount' => $quotationMetrics['validQuotationCount'],
            'validQuotationPossibleTurnover' => $quotationMetrics['validQuotationPossibleTurnover'],
            'salesRepresentatives' => $filters['salesRepresentatives'],
            'customers' => $filters['customers'],
            'erpProjects' => $user->hasRole(RoleType::ADMIN) ? Inertia::defer(
                fn () => ERPProjectResource::collection(
                    GetERPProjects::run(
                        $erpId,
                        $salesRepresentative,
                        $request->projectStatus,
                        $request->projectPhase
                    )
                )
            ) : null,
            'projectStatuses' => $user->hasRole(RoleType::ADMIN) ? ProjectStatus::values() : [],
            'projectPhases' => $user->hasRole(RoleType::ADMIN) ? ProjectPhase::values() : [],
        ]);
    }
}
