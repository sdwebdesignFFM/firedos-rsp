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

    public function handle(string $erpCustomerId): Organization
    {
        $customerFromERP = ERPCustomer::findOrFail($erpCustomerId);

        if (! $this->hasAddress($customerFromERP)) {
            throw new \InvalidArgumentException('A request to create an organization must include an address.');
        }

        $organization = DB::transaction(function () use ($customerFromERP) {
            $organization = Organization::create([
                'erp_id' => $customerFromERP->customer_id,
                'name' => $customerFromERP->name,
                'additional_information' => $customerFromERP->additional_info,
            ]);

            $organization->addresses()->create([
                'street' => $customerFromERP->street,
                'zip_code' => $customerFromERP->zip_code,
                'city' => $customerFromERP->city,
                'phone' => $customerFromERP->phone,
                'email' => $customerFromERP->email,
                'type' => AddressType::BILLING,
            ]);

            return $organization;
        });

        return $organization;
    }

    private function hasAddress(ERPCustomer $customerFromERP): bool
    {
        return $customerFromERP->street !== null && $customerFromERP->zip_code !== null && $customerFromERP->city !== null;
    }
}
