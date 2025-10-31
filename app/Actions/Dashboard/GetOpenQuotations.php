<?php

namespace App\Actions\Dashboard;

use App\Models\ERP\ERPOpenQuotation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Lorisleiva\Actions\Concerns\AsAction;

class GetOpenQuotations
{
    use AsAction;

    public function handle(
        ?string $erpId = null,
        ?string $salesRepresentative = null
    ): LengthAwarePaginator {
        return ERPOpenQuotation::query()
            ->when($erpId, function ($query) use ($erpId) {
                return $query->where('CUSTOMER', $erpId);
            })
            ->when($salesRepresentative, function ($query) use ($salesRepresentative) {
                return $query->where('SALDEP', $salesRepresentative);
            })
            ->with(['items'])
            ->latest('DOCNUM')
            ->paginate(
                perPage: 5,
                pageName: 'openQuotationsPage',
            )->withQueryString();
    }
}
