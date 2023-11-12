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
        if (app()->environment(['local', 'staging'])) {
            \App\Models\User::factory()->create([
                'name' => 'Max',
                'email' => 'mnickl@pauly-it.com',
                'password' => bcrypt('FDpauly&87'),
                'locale' => 'DE',
                'timezone' => 'Europe/Berlin',
            ]);

            \App\Models\User::factory()->create([
                'name' => 'Steffen',
                'email' => 'sfasselt@pauly-it.com',
                'password' => bcrypt('FDpauly&87'),
                'locale' => 'DE',
                'timezone' => 'Europe/Berlin',
            ]);

            \App\Models\User::factory()->create([
                'name' => 'Frank',
                'email' => 'frank.preiss@firedos.de',
                'password' => bcrypt('FDpauly&87'),
                'locale' => 'DE',
                'timezone' => 'Europe/Berlin',
            ]);

            \App\Models\User::factory()->create([
                'name' => 'Jacob',
                'email' => 'daniel.jacob@firedos.de',
                'password' => bcrypt('FDpauly&87'),
                'locale' => 'DE',
                'timezone' => 'Europe/Berlin',
            ]);

            \App\Models\User::factory()->create([
                'name' => 'Christin',
                'email' => 'christin.vohla@firedos.de',
                'password' => bcrypt('FDpauly&87'),
                'locale' => 'DE',
                'timezone' => 'Europe/Berlin',
            ]);

            \App\Models\User::factory()->create([
                'name' => 'Friedrich',
                'email' => 'friedrich.bruenig@firedos.de',
                'password' => bcrypt('FDpauly&87'),
                'locale' => 'DE',
                'timezone' => 'Europe/Berlin',
            ]);

            \App\Models\User::factory()->create([
                'name' => 'Philipp',
                'email' => 'philipp.hacke@firedos.de',
                'password' => bcrypt('FDpauly&87'),
                'locale' => 'DE',
                'timezone' => 'Europe/Berlin',
            ]);

            \App\Models\User::factory()->create([
                'name' => 'Markus',
                'email' => 'mpauly@pauly-it.com',
                'password' => bcrypt('FDpauly&87'),
                'locale' => 'DE',
                'timezone' => 'Europe/Berlin',
            ]);
        }

        $this->call([
            TagSeeder::class,
            UserSeeder::class,
            BoardSeeder::class,
            ForumThreadSeeder::class,
            CalendarSeeder::class,
            FolderSeeder::class,
            GroupSeeder::class,
            ProductCategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}
