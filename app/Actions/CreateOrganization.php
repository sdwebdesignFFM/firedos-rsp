<?php

namespace App\Actions;

use App\Models\Enums\AddressType;
use App\Models\ERP\ERPCustomer;
use App\Models\Organization;
use Illuminate\Support\Facades\DB;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateOrganization
{
    use AsAction;

    public function handle(string $erpId): Organization
    {
        $customerFromERP = ERPCustomer::query()
            ->where('CUSTOMER', $erpId)
            ->firstOrFail();

        if (!$this->hasAddress($customerFromERP)) {
            throw new \InvalidArgumentException('A request to create an organization must include an address.');
        }

        $organization = DB::transaction(function () use ($customerFromERP) {
            $organization = Organization::create([
                'erp_id' => $customerFromERP->CUSTOMER,
                'name' => $customerFromERP->NAME1,
                'additional_information' => $customerFromERP->NAME2,
            ]);

            $organization->addresses()->create([
                'street' => $customerFromERP->ADDRESSLINE1,
                'zip_code' => $customerFromERP->ZIPSTREET,
                'city' => $customerFromERP->CITY,
                'phone' => $customerFromERP->TELNUM,
                'email' => $customerFromERP->TLXNUM,
                'type' => AddressType::BILLING,
            ]);

            return $organization;
        });


        return $organization;
    }

    private function hasAddress(ERPCustomer $customerFromERP): bool
    {
        return $customerFromERP->ADDRESSLINE1 !== null && $customerFromERP->ZIPSTREET !== null && $customerFromERP->CITY !== null;
    }
}
