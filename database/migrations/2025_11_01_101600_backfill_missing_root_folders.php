<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ensure all existing users have root and shared folders
        User::chunkById(200, function ($users) {
            /** @var \App\Models\User $user */
            foreach ($users as $user) {
                $user->ensureRootAndSharedFolders();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op: cannot safely determine which root/shared folders were created here
    }
};
