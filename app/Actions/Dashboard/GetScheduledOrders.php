<?php

namespace App\Actions\Dashboard;

use App\Models\ERP\ERPScheduledOrder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Lorisleiva\Actions\Concerns\AsAction;

class GetScheduledOrders
{
    use AsAction;

    public function handle(
        ?string $erpId = null,
        ?string $salesRepresentative = null
    ): LengthAwarePaginator {
        return ERPScheduledOrder::query()
            ->openOrders()
            ->when($erpId, function ($query) use ($erpId) {
                return $query->where('CUSTOMER', $erpId);
            })
            ->when($salesRepresentative, function ($query) use ($salesRepresentative) {
                return $query->where('SALDEPT', $salesRepresentative);
            })
            ->with(['items' => function ($query) {
                $query->onlyOpenItems();
            }, 'erpCustomer'])
            ->latest('DOCNUM')
            ->paginate(
                perPage: 5,
                pageName: 'scheduledOrdersPage',
            )->withQueryString();
    }
}
