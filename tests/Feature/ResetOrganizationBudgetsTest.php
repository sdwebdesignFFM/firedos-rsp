<?php

use App\Models\Organization;
use App\Models\OrganizationBudget;

use function Pest\Laravel\artisan;

it('should reset the organization budgets at the start of a new year', function () {
    $organizations = Organization::factory()->count(3)->create();

    $organizations->each(function (Organization $organization) {
        $organization->organizationBudgets()->update([
            'budget_amount' => 25,
        ]);
    });

    expect(OrganizationBudget::count())->toBe(3);
    expect(OrganizationBudget::where('budget_amount', 25)->count())->toBe(3);

    artisan('budgets:reset');

    expect(OrganizationBudget::count())->toBe(3);
    // Amount * 100 because its stored in cents
    expect(OrganizationBudget::where('budget_amount', 100000)->count())->toBe(3);
});
