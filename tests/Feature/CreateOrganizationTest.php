<?php

use App\Actions\CreateOrganization;
use App\Models\Enums\AddressType;
use App\Models\ERP\ERPCustomer;

it('should fail if no address is provided', function () {
    $erpCustomer = ERPCustomer::factory([
        'street' => null,
        'zip_code' => null,
        'city' => null,
    ])->create();

    CreateOrganization::run($erpCustomer->id);
})->expectExceptionMessage('A request to create an organization must include an address.');

it('should create an organization', function () {
    $erpCustomer = ERPCustomer::factory()
        ->create();

    $organization = CreateOrganization::run($erpCustomer->id);

    expect($organization)
        ->erp_id->toBe($erpCustomer->customer_id)
        ->name->toBe($erpCustomer->name)
        ->additional_information->toBe($erpCustomer->additional_info);

    expect($organization->addresses->first())
        ->street->toBe($erpCustomer->street)
        ->zip_code->toBe($erpCustomer->zip_code)
        ->city->toBe($erpCustomer->city)
        ->phone->toBe($erpCustomer->phone)
        ->email->toBe($erpCustomer->email)
        ->type->toBe(AddressType::BILLING);
});
