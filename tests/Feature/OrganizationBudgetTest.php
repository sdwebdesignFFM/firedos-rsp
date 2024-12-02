<?php

use App\Models\Organization;
use App\Models\OrganizationBudget;

it('belongs to organization', function () {
    $organizationBudget = OrganizationBudget::factory()->create();

    expect($organizationBudget->organization)
        ->toBeInstanceOf(Organization::class);
});
