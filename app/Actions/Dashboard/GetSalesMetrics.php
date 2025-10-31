<?php

namespace App\Actions\Dashboard;

use App\Models\ERP\ERPScheduledOrder;
use App\Models\ERP\ERPScheduledOrderTest;
use Illuminate\Support\Number;
use Lorisleiva\Actions\Concerns\AsAction;

class GetSalesMetrics
{
    use AsAction;

    public function handle(?string $erpId = null, ?string $salesRepresentative = null): array
    {
        $salesYtd = ERPScheduledOrderTest::query()
            ->when($erpId, function ($query) use ($erpId) {
                return $query->where('CUSTOMER', $erpId);
            })
            ->openOrders()
            ->when($salesRepresentative, function ($query) use ($salesRepresentative) {
                return $query->where('SALDEPT', $salesRepresentative);
            })
            ->whereYear('VALIDFROM', now()->year)
            ->sum('GRANDTOTAL');

        $pendingTurnover = ERPScheduledOrder::query()
            ->when($erpId, function ($query) use ($erpId) {
                return $query->where('CUSTOMER', $erpId);
            })
            ->when($salesRepresentative, function ($query) use ($salesRepresentative) {
                return $query->where('SALDEPT', $salesRepresentative);
            })
            ->where('ORDSTAT', '<=', 1)
            ->sum('GRANDTOTAL');

        return [
            'salesYtd' => Number::currency($salesYtd, 'EUR'),
            'pendingTurnover' => Number::currency($pendingTurnover, 'EUR'),
        ];
    }
}
