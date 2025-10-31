<?php

namespace App\Actions\Dashboard;

use App\Http\Resources\ERPCustomerResource;
use App\Http\Resources\SalesRepresentativeResource;
use App\Models\ERP\ERPCustomer;
use App\Models\SalesRepresentative;
use Lorisleiva\Actions\Concerns\AsAction;

class GetDashboardFilters
{
    use AsAction;

    public function handle(?string $erpId = null, ?string $salesRepresentative = null): array
    {
        $salesRepresentatives = SalesRepresentativeResource::collection(
            SalesRepresentative::query()
                ->orderBy('DEPTNAME')
                ->get()
        );

        $customers = ERPCustomerResource::collection(
            ERPCustomer::query()
                ->when($erpId, function ($query) use ($erpId) {
                    return $query->where('customer_id', $erpId);
                })
                ->when($salesRepresentative, function ($query) use ($salesRepresentative) {
                    return $query->where('sales_department', $salesRepresentative);
                })
                ->orderBy('name')
                ->get()
        );

        return [
            'salesRepresentatives' => $salesRepresentatives,
            'customers' => $customers,
        ];
    }
}
