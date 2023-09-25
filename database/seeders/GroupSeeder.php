<?php

namespace Database\Seeders;

use App\Models\Group;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createDefaultGroups();
    }

    private function createDefaultGroups()
    {
        // Staff
        Group::query()->firstOrCreate([
            'name' => 'Staff',
        ]);

        // Partners
        Group::query()->firstOrCreate([
            'name' => 'Partners',
        ]);
    }
}
