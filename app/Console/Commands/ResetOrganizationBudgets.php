<?php

namespace App\Console\Commands;

use App\Models\Organization;
use Illuminate\Console\Command;

class ResetOrganizationBudgets extends Command
{
    protected $signature = 'budgets:reset';

    protected $description = 'Reset organization budgets at the start of a new year';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $currentYear = now()->year;

        $organizations = Organization::all();

        foreach ($organizations as $organization) {

            $defaultBudgetAmount = $organization->default_budget_amount ?? 1000;

            $organization->organizationBudgets()->updateOrCreate([
                'year' => $currentYear,
            ], [
                'budget_amount' => $defaultBudgetAmount,
            ]);

            $this->info("Budget reset for Organization ID: {$organization->id}");
        }

        $this->info('Organization budgets have been reset successfully.');
    }
}
