<?php

namespace App\Actions\Dashboard;

use App\Models\ERP\ERPOpenQuotation;
use Illuminate\Support\Number;
use Lorisleiva\Actions\Concerns\AsAction;

class GetQuotationMetrics
{
    use AsAction;

    public function handle(?string $erpId = null, ?string $salesRepresentative = null): array
    {
        $query = ERPOpenQuotation::query()
            ->when($erpId, function ($query) use ($erpId) {
                return $query->where('CUSTOMER', $erpId);
            })
            ->when($salesRepresentative, function ($query) use ($salesRepresentative) {
                return $query->where('SALDEP', $salesRepresentative);
            })
            ->valid();

        $count = $query->count();
        $turnover = $query->sum('GRANDTOTAL');

        return [
            'validQuotationCount' => $count,
            'validQuotationPossibleTurnover' => Number::currency($turnover, 'EUR'),
        ];
    }
}
