<?php

namespace Database\Seeders;

use App\Models\Enums\RoleType;
use App\Models\Enums\SharePermissionType;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FolderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $systemUser = User::query()->firstOrCreate([
            'name' => 'System',
            'email' => 'system@firedos.de',
        ], [
            'password' => Hash::make(Str::password(14)),
        ]);

        // Update the root folder name to SyncedOneDrive without triggering the updating event
        $systemRootFolder = tap($systemUser->getRootFolder(), fn (Folder $folder) => $folder
            ->withoutEvents(function () use ($folder) {
                $folder->update([
                    'name' => 'Synced OneDrive',
                    'slug' => Str::slug('SyncedOneDrive'),
                    'onedrive_id' => 'root',
                ]);
            }));

        $adminsAndStaff = User::role([RoleType::ADMIN, RoleType::STAFF])
            ->get()
            ->toArray();

        $systemRootFolder->share(
            users: $adminsAndStaff,
            groups: [],
            permission: SharePermissionType::WRITE->value
        );
    }
}
