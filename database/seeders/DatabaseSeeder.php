<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            RoleSeeder::class,
            TagSeeder::class,
            UserSeeder::class,
            BoardSeeder::class,
            ForumThreadSeeder::class,
            CalendarSeeder::class,
            FolderSeeder::class,
            GroupSeeder::class,
            ProductCategorySeeder::class,
            ProductSeeder::class,
            OrganizationSeeder::class,
        ]);
    }
}
