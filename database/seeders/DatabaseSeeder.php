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
            ]);

            \App\Models\User::factory()->create([
                'name' => 'Steffen',
                'email' => 'sfasselt@pauly-it.com',
            ]);
        }

        $this->call([
            UserSeeder::class,
            BoardSeeder::class,
            ForumThreadSeeder::class,
            // CommentSeeder::class,
        ]);
    }
}
