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
        Schema::table('one_drive_syncs', function (Blueprint $table) {
            $table->string('folder_name')->after('folder_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('one_drive_syncs', function (Blueprint $table) {
            $table->dropColumn('folder_name');
        });
    }
};
