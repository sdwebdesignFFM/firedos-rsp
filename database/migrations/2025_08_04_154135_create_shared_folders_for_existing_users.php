<?php

use App\Models\Folder;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create shared folders for all existing users
        User::all()->each(function (User $user) {
            if (! $user->getSharedFolder()) {
                Folder::create([
                    'name' => 'Shared',
                    'owner_id' => $user->id,
                    'parent_id' => null,
                    'is_shared_root' => true,
                ]);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove all shared folders
        Folder::where('is_shared_root', true)->delete();
    }
};
