<?php

namespace Database\Seeders;

use App\Models\Enums\AddressType;
use App\Models\Organization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organization = Organization::updateOrCreate([
            'name' => 'FireDos'
        ]);

        if ($organization->billingAddress()->exists()) {
            return;
        }

        $organization->billingAddress()->updateOrCreate([
            'street' => 'Auf d. Kaulbahn 6',
            'zip_code' => '61200',
            'city' => 'Wölfersheim',
            'state' => 'Hessen',
            'country' => 'Germany',
            'phone' => '06036 97960',
            'email' => 'info@firedos.de',
            'type' => AddressType::BILLING,
        ]);
    }
}
