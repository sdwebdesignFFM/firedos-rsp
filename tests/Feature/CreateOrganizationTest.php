<?php

use App\Actions\CreateOrganization;
use App\Models\Enums\AddressType;
use App\Models\ERP\ERPCustomer;

it('should fail if no address is provided', function () {
    $customerFromERP = ERPCustomer::factory([
        'ADDRESSLINE1' => null,
        'ZIPSTREET' => null,
        'CITY' => null,
    ])
        ->create();

    CreateOrganization::run($customerFromERP->CUSTOMER);
})->expectExceptionMessage('A request to create an organization must include an address.');

it('should create an organization', function () {
    $customerFromERP = ERPCustomer::factory()
        ->create();

    $organization = CreateOrganization::run($customerFromERP->CUSTOMER);

    expect($organization)
        ->erp_id->toBe($customerFromERP->CUSTOMER)
        ->name->toBe($customerFromERP->NAME1)
        ->additional_information->toBe($customerFromERP->NAME2);

    expect($organization->addresses->first())
        ->street->toBe($customerFromERP->ADDRESSLINE1)
        ->zip_code->toBe($customerFromERP->ZIPSTREET)
        ->city->toBe($customerFromERP->CITY)
        ->phone->toBe($customerFromERP->TELNUM)
        ->email->toBe($customerFromERP->TLXNUM)
        ->type->toBe(AddressType::BILLING);
});
