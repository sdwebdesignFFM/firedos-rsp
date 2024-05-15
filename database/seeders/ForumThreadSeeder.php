<?php

namespace Database\Seeders;

use App\Models\ForumThread;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ForumThreadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (app()->environment(['local'])) {
            $users = User::all();
            ForumThread::factory()
                ->recycle($users)
                ->forCategory()
                ->forUser()
                ->hasPosts(3)
                ->create([
                    'title' => 'First Thread',
                ]);
        }
    }
}
