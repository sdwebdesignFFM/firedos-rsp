<?php

namespace Database\Seeders;

use App\Models\Enums\SharePermissionType;
use App\Models\Folder;
use App\Models\Share;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FolderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $folders = Folder::factory()->for($users->first(), 'owner')
            ->count(10)
            ->create();

        $folders->each(function ($folder) use ($users) {
            $randomUsers = $users->random(rand(1, $users->count()));

            foreach ($randomUsers as $user) {
                $folder->shares()->create([
                    'shared_with_id' => $user->id,
                    'owner_id' => $users->first()->id,
                    'permission' => SharePermissionType::WRITE
                ]);
            }
        });
    }
}
