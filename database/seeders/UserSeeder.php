<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (app()->environment(['local', 'staging'])) {
            \App\Models\User::factory()->create([
                'name' => 'Max',
                'email' => 'mnickl@pauly-it.com',
                'password' => bcrypt('FDpauly&87'),
                'locale' => 'DE',
                'timezone' => 'Europe/Berlin',
            ])->assignRole('admin');

            \App\Models\User::factory()->create([
                'name' => 'Steffen',
                'email' => 'sfasselt@pauly-it.com',
                'password' => bcrypt('FDpauly&87'),
                'locale' => 'DE',
                'timezone' => 'Europe/Berlin',
            ])->assignRole('admin');

            \App\Models\User::factory()->create([
                'name' => 'Frank',
                'email' => 'frank.preiss@firedos.de',
                'password' => bcrypt('FDpauly&87'),
                'locale' => 'DE',
                'timezone' => 'Europe/Berlin',
            ])->assignRole('admin');

            \App\Models\User::factory()->create([
                'name' => 'Jacob',
                'email' => 'daniel.jacob@firedos.de',
                'password' => bcrypt('FDpauly&87'),
                'locale' => 'DE',
                'timezone' => 'Europe/Berlin',
            ])->assignRole('admin');

            \App\Models\User::factory()->create([
                'name' => 'Christin',
                'email' => 'christin.vohla@firedos.de',
                'password' => bcrypt('FDpauly&87'),
                'locale' => 'DE',
                'timezone' => 'Europe/Berlin',
            ])->assignRole('admin');

            \App\Models\User::factory()->create([
                'name' => 'Friedrich',
                'email' => 'friedrich.bruenig@firedos.de',
                'password' => bcrypt('FDpauly&87'),
                'locale' => 'DE',
                'timezone' => 'Europe/Berlin',
            ])->assignRole('admin');

            \App\Models\User::factory()->create([
                'name' => 'Philipp',
                'email' => 'philipp.hacke@firedos.de',
                'password' => bcrypt('FDpauly&87'),
                'locale' => 'DE',
                'timezone' => 'Europe/Berlin',
            ])->assignRole('admin');

            \App\Models\User::factory()->create([
                'name' => 'Markus',
                'email' => 'mpauly@pauly-it.com',
                'password' => bcrypt('FDpauly&87'),
                'locale' => 'DE',
                'timezone' => 'Europe/Berlin',
            ])->assignRole('admin');
        }

        if (app()->environment(['local'])) {
            $admins = User::factory(20)->create();
            $admins->each->assignRole('admin');

            $staffUsers = User::factory(20)->create();
            $staffUsers->each->assignRole('staff');

            $partners = User::factory(20)->create();
            $partners->each->assignRole('partner');
        }
    }
}
