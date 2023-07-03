<?php

namespace Database\Seeders;

use App\Models\ForumThread;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ForumThreadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ForumThread::factory()
            ->forCategory()
            ->forUser()
            ->hasPosts(3)
            ->create([
                'title' => 'First Thread',
            ]);
    }
}
