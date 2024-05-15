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
        // $users = User::all();
        // dd($users[0]->getRootFolder());
        // foreach ($users as $user) {
        //     $user->ownedFolders()->create([
        //         'name' => 'My Subfolder',
        //         'parent_id' => $user->getRootFolder()->id,
        //     ]);
        // }
    }
}
