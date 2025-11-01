<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('shares', function (Blueprint $table) {
            // For share lookup queries filtering by user + shareable
            $table->index(['shared_with_id', 'shareable_type', 'shareable_id'], 'shares_user_lookup');

            // For share lookup queries filtering by group + shareable
            $table->index(['group_id', 'shareable_type', 'shareable_id'], 'shares_group_lookup');
        });

        Schema::table('folders', function (Blueprint $table) {
            // For folder hierarchy queries
            $table->index(['owner_id', 'parent_id'], 'folders_owner_parent');
        });

        Schema::table('files', function (Blueprint $table) {
            // For file queries within folders
            $table->index(['folder_id', 'owner_id'], 'files_folder_owner');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shares', function (Blueprint $table) {
            $table->dropIndex('shares_user_lookup');
            $table->dropIndex('shares_group_lookup');
        });

        Schema::table('folders', function (Blueprint $table) {
            $table->dropIndex('folders_owner_parent');
        });

        Schema::table('files', function (Blueprint $table) {
            $table->dropIndex('files_folder_owner');
        });
    }
};
