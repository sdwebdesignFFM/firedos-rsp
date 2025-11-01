<?php

namespace App\Actions\Dashboard;

use App\Models\ERP\ERPCustomer;
use App\Models\ERP\ERPProject;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Lorisleiva\Actions\Concerns\AsAction;

class GetERPProjects
{
    use AsAction;

    public function handle(
        ?string $erpId = null,
        ?string $salesRepresentative = null,
        ?string $projectStatus = null,
        ?string $probabilitySort = null
    ): LengthAwarePaginator {
        return ERPProject::query()
            ->active()
            ->when($erpId, function ($query) use ($erpId) {
                return $query->where('CONTACTNUM', $erpId);
            })
            ->when($salesRepresentative, function ($query) use ($salesRepresentative) {
                $customerIds = ERPCustomer::where('sales_department', $salesRepresentative)
                    ->pluck('customer_id')
                    ->toArray();

                return $query->whereIn('CONTACTNUM', $customerIds);
            })
            ->when($projectStatus, function ($query) use ($projectStatus) {
                return $query->where('STATUS', $projectStatus);
            })
            ->with('erpCustomer')
            ->when($probabilitySort, function ($query) use ($probabilitySort) {
                return $query->orderBy('PROBABILITY', $probabilitySort);
            }, function ($query) {
                return $query->latest('CREATEDAT');
            })
            ->paginate(
                perPage: 7,
                pageName: 'erpProjectsPage',
            )->withQueryString();
    }
}
