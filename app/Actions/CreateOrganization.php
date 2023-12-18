<?php

namespace App\Actions;

use App\Models\ERP\ERPCustomer;
use App\Models\Organization;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateOrganization
{
    use AsAction;

    public function handle(string $erpId): Organization
    {
        $customerFromERP = ERPCustomer::query()
            ->where('CUSTOMER', $erpId)
            ->firstOrFail();

        return Organization::create([
            'erp_id' => $customerFromERP->CUSTOMER,
            'name' => $customerFromERP->NAME1,
        ]);
    }
}
